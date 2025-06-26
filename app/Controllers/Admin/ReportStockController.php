<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ItemModel;
use App\Models\UnitModel;
use App\Models\MenuModel;
use App\Models\MenuItemsModel;
use App\Models\WilayahModel;
use App\Models\Orders;
use App\Models\OrderDetails;
use App\Models\MenuMaster;

class ReportStockController extends BaseController
{
    protected $itemModel;
    protected $unitModel;
    protected $menuModel;
    protected $menuItemsModel;
    protected $wilayahModel;
    protected $ordersModel;
    protected $orderDetailsModel;
    protected $menuMasterModel;


    public function __construct()
    {
        $this->itemModel = new ItemModel();
        $this->unitModel = new UnitModel();
        $this->menuModel = new MenuModel();
        $this->menuItemsModel = new MenuItemsModel();
        $this->wilayahModel = new WilayahModel();
        $this->ordersModel = new Orders();
        $this->orderDetailsModel = new OrderDetails();
        $this->menuMasterModel = new MenuMaster();
    }
    public function index()
    {
        // unit model
        $units = $this->unitModel->findAll();
        $data['units'] = $units;

        // wilayah model
        $wilayah = $this->wilayahModel->withParent()->findAll();
        $data['wilayah'] = $wilayah;

        $header['title'] = 'Report Stock';
        echo view('partials/header', $header);
        echo view('partials/top_menu');
        echo view('partials/side_menu');
        echo view('pages/report_stock/index', $data);
        echo view('partials/footer');
    }

    public function read()
    {
        $request = $this->request;

        $start = $request->getGet('start');
        $length = $request->getGet('length');
        $search = $request->getGet('search')['value'];
        $draw = $request->getGet('draw');
        $wilayahId = $request->getGet('wilayah');
        $kotaId = $request->getGet('kota');
        $unit = $request->getGet('unit');
        $startDate = $request->getGet('startDate');
        $endDate = $request->getGet('endDate');

        $builder = $this->ordersModel->builder()
            ->select('
        orders.*,
        wilayah.name as province_name,
        city.name as city_name,
        order_details.qty as order_qty,
        menu_items.qty as item_per_menu,
        item.id as item_id,
        item.item_name as item_name,
        item.item_code as item_code,
        unit.unit_name as unit_name,
        unit.unit_code as unit_code,
        (order_details.qty * menu_items.qty) as total_item_used
    ')
            ->join('wilayah', 'wilayah.id = orders.province_id', 'left')
            ->join('wilayah as city', 'city.id = orders.city_id', 'left')
            ->join('order_details', 'order_details.order_id = orders.id')
            ->join('menu_master', 'menu_master.menu_id = order_details.item_id')
            ->join('menu_items', 'menu_items.menu_id = menu_master.menu_id')
            ->join('item', 'item.id = menu_items.item_id')
            ->join('unit', 'unit.id = item.unit_id')
            ->where('order_status', 'completed');

        // Filter berdasarkan wilayah
        if (!empty($wilayahId)) {
            $builder->where('wilayah.id', $wilayahId);
        }

        // Filter berdasarkan kota
        if (!empty($kotaId)) {
            $builder->where('city.id', $kotaId);
        }




        // Filter berdasarkan unit
        if (!empty($unit)) {
            $builder->where('unit.id', $unit);
        }

        // Filter tanggal
        if (!empty($startDate)) {
            $builder->where('orders.order_date >=', $startDate);
        }

        if (!empty($endDate)) {
            $builder->where('orders.order_date <=', $endDate);
        }

        // Pencarian global
        if (!empty($search)) {
            $builder->groupStart()
                ->like('item.item_name', $search)
                ->orLike('item.item_code', $search)
                ->orLike('city.name', $search)
                ->orLike('unit.unit_name', $search)
                ->groupEnd();
        }

        // Hitung total sebelum pagination
        $total = $builder->countAllResults(false);

        // Pagination
        // $builder->limit($length, $start);

        $data = $builder->get()->getResultArray();

        return $this->response->setJSON([
            'draw' => intval($draw),
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $data,
        ]);
    }
}
