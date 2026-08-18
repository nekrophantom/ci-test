<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Transaction_model — transaksi penjualan (Test 1.B) dan laporannya.
 */
class Transaction_model extends CI_Model
{
	protected $table        = 'transactions';
	protected $detail_table = 'transaction_details';

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Bikin nomor transaksi urut: TRX-00001, TRX-00002, dst.
	 * Nomer diambil dari urutan terakhir yang ada di tabel.
	 */
	public function generate_invoice_no()
	{
		$row = $this->db->query("SELECT MAX(CAST(SUBSTRING_INDEX(invoice_no, '-', -1) AS UNSIGNED)) AS seq FROM transactions")->row();
		$seq = $row && $row->seq !== NULL ? (int) $row->seq + 1 : 1;

		return 'TRX-' . str_pad($seq, 5, '0', STR_PAD_LEFT);
	}

	/**
	 * Simpan transaksi (header + detail) dalam SATU transaksi database.
	 *
	 * Aturannya:
	 *  - subtotal = harga × qty, total = jumlah semua subtotal
	 *  - stok berkurang otomatis (stok akhir = stok awal − qty)
	 *  - qty nggak boleh lebih dari stok
	 *  - kalau ada yang gagal di tengah jalan, semuanya dibatalin (rollback)
	 *    biar data tetap konsisten
	 *
	 * @param string $invoice_no nomor transaksi
	 * @param string $date       format Y-m-d H:i:s
	 * @param array  $items      [['product_id'=>..,'price'=>..,'qty'=>..], ...]
	 * @param int    $user_id    kasir yang nginput
	 *
	 * @return array ['success'=>bool, 'message'=>string, 'transaction_id'=>int]
	 */
	public function create_transaction($invoice_no, $date, $items, $user_id)
	{
		$this->db->trans_begin();

		try
		{
			// 1. Simpan header dulu, total-nya diisi belakangan.
			$this->db->insert($this->table, array(
				'invoice_no'       => $invoice_no,
				'transaction_date' => $date,
				'total'            => 0,
				'user_id'          => $user_id,
			));
			$transaction_id = $this->db->insert_id();

			$total = 0;

			// 2. Proses satu-satu semua barang yang dibeli: simpan detail + kurangin stok.
			foreach ($items as $item)
			{
				$product_id = (int) $item['product_id'];
				$price      = (float) $item['price'];
				$qty        = (int) $item['qty'];

				if ($qty <= 0)
				{
					throw new Exception('Qty harus lebih dari 0.');
				}

				// Kunci dulu baris produknya biar dua transaksi nggak jalan barengan.
				$stock_now = $this->db->query('SELECT stock FROM products WHERE id = ? FOR UPDATE', array($product_id))->row();

				if ( ! $stock_now)
				{
					throw new Exception('Barang tidak ditemukan.');
				}

				if ((int) $stock_now->stock < $qty)
				{
					throw new Exception('Stok ' . $product_id . ' tidak cukup (tersedia ' . (int) $stock_now->stock . ').');
				}

				// Kurangin stok, WHERE-nya sekalian ngejagain biar nggak minus.
				$ok = $this->db->query('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?', array($qty, $product_id, $qty));
				if ( ! $ok || $this->db->affected_rows() !== 1)
				{
					throw new Exception('Gagal mengurangi stok barang.');
				}

				$subtotal = $price * $qty;
				$total   += $subtotal;

				// Simpan detail barang.
				$this->db->insert($this->detail_table, array(
					'transaction_id' => $transaction_id,
					'product_id'     => $product_id,
					'price'          => $price,
					'qty'            => $qty,
					'subtotal'       => $subtotal,
				));

				// Catat jejak stoknya juga, biar nanti bisa dilacak.
				$this->db->insert('stock_histories', array(
					'product_id'   => $product_id,
					'type'         => 'out',
					'qty_change'   => -$qty,
					'stock_before' => (int) $stock_now->stock,
					'stock_after'  => (int) $stock_now->stock - $qty,
					'note'         => $invoice_no,
					'user_id'      => $user_id,
				));
			}

			// 3. Baru update total di header.
			$this->db->where('id', $transaction_id)->update($this->table, array('total' => $total));
		}
		catch (Exception $e)
		{
			$this->db->trans_rollback();
			return array('success' => FALSE, 'message' => $e->getMessage(), 'transaction_id' => 0);
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE)
		{
			$this->db->trans_rollback();
			return array('success' => FALSE, 'message' => 'Terjadi kesalahan saat menyimpan transaksi.', 'transaction_id' => 0);
		}

		return array('success' => TRUE, 'message' => 'Transaksi ' . $invoice_no . ' berhasil disimpan.', 'transaction_id' => $transaction_id);
	}

	/**
	 * List transaksi buat halaman riwayat & laporan. Bisa difilter no. transaksi
	 * dan rentang tanggal.
	 */
	public function get_paged($limit, $offset, $invoice_no = '', $start_date = '', $end_date = '')
	{
		$this->_apply_filter($invoice_no, $start_date, $end_date);

		return $this->db->select('transactions.*, users.full_name, users.username')
			->from($this->table)
			->join('users', 'users.id = transactions.user_id', 'LEFT')
			->order_by('transactions.id', 'DESC')
			->limit($limit, $offset)
			->get()->result();
	}

	/**
	 * Total transaksi sesuai filter — buat pagination.
	 */
	public function count_all($invoice_no = '', $start_date = '', $end_date = '')
	{
		$this->_apply_filter($invoice_no, $start_date, $end_date);
		return $this->db->count_all_results($this->table);
	}

	/**
	 * Ringkasan buat laporan: jumlah transaksi & total penjualan sesuai filter.
	 */
	public function get_summary($invoice_no = '', $start_date = '', $end_date = '')
	{
		$this->_apply_filter($invoice_no, $start_date, $end_date);

		return $this->db->select('COUNT(id) AS total_transaksi, COALESCE(SUM(total), 0) AS total_penjualan')
			->from($this->table)
			->get()->row();
	}

	/**
	 * Filter barengan buat laporan & riwayat. Yang kosong nggak usah diikutkan.
	 */
	private function _apply_filter($invoice_no = '', $start_date = '', $end_date = '')
	{
		if ( ! empty($invoice_no))
		{
			$this->db->like('transactions.invoice_no', $invoice_no);
		}

		if ( ! empty($start_date))
		{
			$this->db->where('DATE(transactions.transaction_date) >=', $start_date);
		}

		if ( ! empty($end_date))
		{
			$this->db->where('DATE(transactions.transaction_date) <=', $end_date);
		}
	}

	/**
	 * Detail transaksi: info transaksi + list barangnya (Test 1.C).
	 *
	 * @return array ['header'=>object, 'items'=>array] | NULL kalau nggak ketemu
	 */
	public function get_detail($id)
	{
		$header = $this->db->select('transactions.*, users.full_name, users.username')
			->from($this->table)
			->join('users', 'users.id = transactions.user_id', 'LEFT')
			->where('transactions.id', $id)
			->get()->row();

		if ( ! $header)
		{
			return NULL;
		}

		$items = $this->db->select('transaction_details.*, products.code, products.name, products.unit')
			->from($this->detail_table)
			->join('products', 'products.id = transaction_details.product_id', 'LEFT')
			->where('transaction_details.transaction_id', $id)
			->order_by('transaction_details.id', 'ASC')
			->get()->result();

		return array('header' => $header, 'items' => $items);
	}

	/**
	 * Cari transaksi dari nomor invoicenya.
	 */
	public function get_by_invoice($invoice_no)
	{
		return $this->db->where('invoice_no', $invoice_no)->get($this->table)->row();
	}

	/**
	 * Barang terlaris (bonus) — aggregat per produk, bisa dibatesin periode.
	 */
	public function get_best_selling($start_date = '', $end_date = '', $limit = 10)
	{
		$this->db->select('products.code, products.name, products.unit, SUM(transaction_details.qty) AS total_qty, SUM(transaction_details.subtotal) AS total_omzet')
			->from($this->detail_table)
			->join('products', 'products.id = transaction_details.product_id', 'LEFT')
			->join('transactions', 'transactions.id = transaction_details.transaction_id', 'INNER');

		if ( ! empty($start_date))
		{
			$this->db->where('DATE(transactions.transaction_date) >=', $start_date);
		}

		if ( ! empty($end_date))
		{
			$this->db->where('DATE(transactions.transaction_date) <=', $end_date);
		}

		return $this->db->group_by('transaction_details.product_id')
			->order_by('total_qty', 'DESC')
			->limit($limit)
			->get()->result();
	}

	/**
	 * Penjualan per hari buat grafik di dashboard — defaultnya 7 hari terakhir.
	 */
	public function get_daily_sales($days = 7)
	{
		return $this->db->select('DATE(transaction_date) AS tgl, COUNT(id) AS jumlah_transaksi, COALESCE(SUM(total),0) AS total')
			->where('transaction_date >=', date('Y-m-d', strtotime('-' . $days . ' days')))
			->group_by('DATE(transaction_date)')
			->order_by('tgl', 'ASC')
			->get($this->table)->result();
	}
}
