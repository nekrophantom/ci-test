<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Report — laporan penjualan (Test 1.D) + export Excel.
 */
class Report extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_login();

		$this->load->model('Transaction_model');
	}

	/**
	 * Laporan penjualan. Bisa disaring pakai periode tanggal atau no. transaksi.
	 * Ada ringkasan jumlah transaksi & total penjualan di atas tabel.
	 */
	public function index()
	{
		$this->data['title'] = 'Laporan Penjualan';

		$invoice = $this->input->get('invoice');
		$start   = $this->input->get('start_date');
		$end     = $this->input->get('end_date');

		$per_page = 15;
		$total    = $this->Transaction_model->count_all($invoice, $start, $end);
		$offset   = (int) $this->input->get('per_page');

		$this->data['transactions']  = $this->Transaction_model->get_paged($per_page, $offset, $invoice, $start, $end);
		$this->data['summary']       = $this->Transaction_model->get_summary($invoice, $start, $end);
		$this->data['total']         = $total;
		$this->data['invoice']       = $invoice;
		$this->data['start_date']    = $start;
		$this->data['end_date']      = $end;

		$this->load->library('pagination');
		$config = array(
			'base_url'       => site_url('report/index'),
			'total_rows'     => $total,
			'per_page'       => $per_page,
			'page_query_string' => TRUE,
			'query_string_segment' => 'per_page',
			'full_tag_open'  => '<ul class="pagination pagination-sm mb-0">',
			'full_tag_close' => '</ul>',
			'first_tag_open' => '<li class="page-item">',
			'first_tag_close'=> '</li>',
			'first_link'     => '&laquo;',
			'last_tag_open'  => '<li class="page-item">',
			'last_tag_close' => '</li>',
			'last_link'      => '&raquo;',
			'next_tag_open'  => '<li class="page-item">',
			'next_tag_close' => '</li>',
			'prev_tag_open'  => '<li class="page-item">',
			'prev_tag_close' => '</li>',
			'cur_tag_open'   => '<li class="page-item active"><a class="page-link" href="#">',
			'cur_tag_close'  => '</a></li>',
			'num_tag_open'   => '<li class="page-item">',
			'num_tag_close'  => '</li>',
		);
		$this->pagination->initialize($config);
		$this->data['pagination'] = $this->pagination->create_links();

		$this->load->view('report/index', $this->data);
	}

	/**
	 * Export laporan ke Excel (bonus). Ini sebenernya HTML tabel yang
	 * di-save sebagai .xls — oleh Excel tetep kebuka. Tanpa library tambahan.
	 */
	public function export_excel()
	{
		$invoice = $this->input->get('invoice');
		$start   = $this->input->get('start_date');
		$end     = $this->input->get('end_date');

		$transactions = $this->Transaction_model->get_paged(100000, 0, $invoice, $start, $end);
		$summary      = $this->Transaction_model->get_summary($invoice, $start, $end);

		$filename = 'laporan_penjualan_' . date('Ymd_His') . '.xls';

		header('Content-Type: application/vnd.ms-excel; charset=utf-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Cache-Control: no-cache, no-store, must-revalidate');
		header('Pragma: no-cache');

		echo "\xEF\xBB\xBF"; // BOM UTF-8 biar hurufnya nggak rusak di Excel
		echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
		echo '<head><meta charset="utf-8"><style>td{mso-number-format:\@}</style></head>';
		echo '<body>';
		echo '<h3>Laporan Penjualan</h3>';
		echo '<table border="1">';
		echo '<tr>
			<th>No</th>
			<th>No. Transaksi</th>
			<th>Tanggal</th>
			<th>Total</th>
			<th>Kasir</th>
		</tr>';

		$no = 1;
		foreach ($transactions as $t)
		{
			echo '<tr>';
			echo '<td>' . $no++ . '</td>';
			echo '<td>' . $t->invoice_no . '</td>';
			echo '<td>' . date('d-m-Y H:i', strtotime($t->transaction_date)) . '</td>';
			echo '<td>' . $t->total . '</td>';
			echo '<td>' . $t->full_name . '</td>';
			echo '</tr>';
		}
		echo '</table>';

		echo '<p><strong>Total Transaksi: ' . $summary->total_transaksi . '</strong></p>';
		echo '<p><strong>Total Penjualan: ' . number_format($summary->total_penjualan, 2, ',', '.') . '</strong></p>';
		echo '</body></html>';
		exit;
	}
}
