<?php

namespace App\Controllers;

use App\Models\WilayahModel;
use App\Models\MenuMaster;
use App\Models\MenuPackages;
use App\Models\MenuExtras;
use App\Models\MenuMasterIcons;
use App\Models\MenuMasterTags;
use App\Models\RelatedMenuMaster;
use App\Models\Orders;
use App\Models\Customer;
use App\Models\PromoBannerModel;
use App\Models\SliderModel;
use App\Models\MenupackageItems;
use App\Models\MenuItemsInGroup;
use App\Models\OrderDetails;
class Home extends BaseController
{
    protected $menuMasterModel;
    protected $menuPackagesModel;
    protected $menuExtrasModel;
    protected $menuMasterIconsModel;
    protected $menuMasterTagsModel;
    protected $relatedMenuMasterModel;
    protected $ordersModel;
    protected $customerModel;
    protected $promoBannerModel;
    protected $sliderModel;
    protected $MenuPackageItems;
    protected $wilayahModel;
    protected $menuItemsInGroupModel;
    protected $orderDetailsModel;


    public function __construct()
    {
        $this->menuMasterModel = new MenuMaster();
        $this->menuPackagesModel = new MenuPackages();
        $this->menuExtrasModel = new MenuExtras();
        $this->menuMasterIconsModel = new MenuMasterIcons();
        $this->menuMasterTagsModel = new MenuMasterTags();
        $this->relatedMenuMasterModel = new RelatedMenuMaster();
        $this->ordersModel = new Orders();
        $this->customerModel = new Customer();
        $this->sliderModel = new SliderModel();
        $this->promoBannerModel = new PromoBannerModel();
        $this->MenuPackageItems = new MenupackageItems();
        $this->wilayahModel = new WilayahModel();
        $this->menuItemsInGroupModel = new MenuItemsInGroup();
        $this->orderDetailsModel = new OrderDetails();
    }

    public function index(): string
    {
        // get session header
        $session = session();
        $order_header = $session->get('order_header');
        // get wilayah
        $wilayahModel = new WilayahModel();
        $provinsi = $wilayahModel->where('group', 'provinsi')->findAll();
        $promoBannerModel = new PromoBannerModel();
        $promoBanner = $promoBannerModel->where('is_active', 1)->findAll();
        $sliderModel = new SliderModel();
        $slider = $sliderModel->where('is_active', 1)->findAll();

        return view('pages/home/index', [
            'provinsi' => $provinsi,
            'promo_banner' => $promoBanner,
            'slider' => $slider,
            '$order_header' => $order_header,
        ]);
    }

    public function menu_list()
    {
        $session = session();
        $cart = $session->get('cart');
        $menuPackages = $this->menuPackagesModel
            ->join('menu_master', 'menu_packages.menu_id = menu_master.menu_id')
            ->findAll();

        return view('pages/home/menu_list', [
            'menu_list' => $menuPackages,
        ]);
    }

    public function getDetailPackage($package_id)
    {
        $package = $this->menuPackagesModel->find($package_id); // Ambil data menu package berdasarkan ID

        // relasi ke menu_package_items by package_id and join with menu_master
        // join with menu_group_id
        $package_details = $this->MenuPackageItems
            ->where('menu_package_items.package_id', $package_id)
            ->join('menu_items_in_group', 'menu_items_in_group.item_id = menu_package_items.item_id')
            ->join('menu_group', 'menu_items_in_group.menu_group_id = menu_group.menu_group_id')
            ->join('menu_master', 'menu_master.menu_id = menu_items_in_group.menu_id')
            ->findAll();


        $grouped = [];

        foreach ($package_details as $item) {
            $group_id = $item['menu_group_id'];

            if (!isset($grouped[$group_id])) {
                $grouped[$group_id] = [
                    'menu_group_name' => $item['menu_group_name'],
                    'package_id' => $item['package_id'],
                    'items' => []
                ];
            }

            $grouped[$group_id]['items'][] = $item;
        }

        $grouped_items = array_values($grouped);
       
            // Ambil data berdasarkan ID menu package
        if ($package) {
            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'package' => $package,
                    'items' => $grouped_items
                ],
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Menu package tidak ditemukan'
            ]);
        }
    }




    public function confirmation_order()
    {
        $session = session();
        $orderModel = $this->ordersModel;
        $customerModel = $this->customerModel;
        $orderDetailsModel = $this->orderDetailsModel;

        $order_header = $session->get('order_header');
        $totalOrder = $session->get('cart_total');
        $cart = $session->get('cart');

        
        // if post and get
        if ($this->request->getMethod() == 'post') {
            $data = [
                'order_no' => uniqid(), // You can generate the order number however you'd like
                'full_name' => $this->request->getPost('full_name'),
                'phone_no' => $this->request->getPost('phone_no'),
                'order_date' => $this->request->getPost('order_date'),
                'city' => $this->request->getPost('city'),
                'address' => $this->request->getPost('address'),
                'event_type' => $this->request->getPost('event_type'),
                'know_from' => $this->request->getPost('know_from'),
                'remarks' => $this->request->getPost('remarks'),
                'order_status' => 'pending',
                'order_total' => $totalOrder,
                'no_telp' => $order_header['no_telp'] ?? '',
                'province_id' => $order_header['provinsi'] ?? '',
                'city_id' => $order_header['kota'] ?? '',
                'order_time' => $order_header['jam'] ?? '',
            ];

            $order = $orderModel->insert($data);

            if ($order) {
                // Redirect or respond as needed
                $order_id = $orderModel->insertID(); // Get the last inserted order ID
                foreach ($cart as $cartItem) {
                    $package_id = $cartItem['package_id'] ?? null;
                    $details = $cartItem['details'];

                    foreach ($details as $detail) {
                        $orderDetailsModel->insert([
                            'order_id'   => $order_id,
                            'item_id'    => $detail['item_id'],
                            'package_id' => $package_id,
                            'item_type'  => $detail['item_type'],
                            'qty'        => $cartItem['qty'] ?? 1, // Default to 1 if not set
                        ]);
                    }
                }

                $checkPhoneCustomer = $customerModel->find(['phone_no' => $data['phone_no']]);
                if (!$checkPhoneCustomer) {
                    $customerModel->insert(
                        [
                            'full_name' => $data['full_name'],
                            'phone_no'  => $data['phone_no'],
                        ]
                    );
                }

                $order_no = $data['order_no'];
                $session->set('order_no', $order_no);
                return redirect()->to('/complete_order'); // Redirect to a success page
            } else {
                // Handle the error, show message, or log it
                return redirect()->back()->with('error', 'There was an error submitting the order.');
            }
            
        } else {
            return view('pages/home/confirmation_order');
        }
    }



    public function getKota($id_provinsi)
    {
        $wilayahModel = new WilayahModel();
        $kota = $wilayahModel->where('group', 'kota')->where('parent_id', $id_provinsi)->findAll();
        return json_encode($kota);
    }


    public function getMenu($menuCode)
    {
        // Ambil data menu berdasarkan menu code
        $menu = $this->menuMasterModel->where('menu_code', $menuCode)->first();

        if (!$menu) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Menu not found'
            ]);
        }

        // Ambil data yang berhubungan dengan menu tersebut
        $menuPackages = $this->menuPackagesModel->where('menu_id', $menu['menu_id'])->findAll();
        $menuExtras = $this->menuExtrasModel->where('menu_id', $menu['menu_id'])->findAll();
        $menuIcons = $this->menuMasterIconsModel->where('menu_id', $menu['menu_id'])->findAll();
        $menuTags = $this->menuMasterTagsModel->where('menu_id', $menu['menu_id'])->findAll();
        $relatedMenus = $this->relatedMenuMasterModel->where('menu_id', $menu['menu_id'])->findAll();

        // Format data untuk response API
        $response = [
            'path' => current_url(),
            'timestamp' => date('Y-m-d H:i:s'),
            'code' => 'EC011200',
            'status' => 'ok',
            'result' => [
                'page' => 1,
                'limit' => 20,
                'count' => 1,
                'data' => [
                    [
                        'menuID' => $menu['menu_id'],
                        // 'categoryDetail' => $menu['menu_category'],
                        'bomID' => 0,
                        'bomName' => '',
                        'menuCode' => $menu['menu_code'],
                        'menuName' => $menu['menu_name'],
                        'menuShortName' => $menu['menu_short_name'],
                        'alternativeMenuName' => $menu['menu_name'],
                        'flagTax' => $menu['flag_tax'] ? 'Yes, Tax' : 'No',
                        'flagOtherTax' => $menu['flag_other_tax'] ? 'Yes' : 'No',
                        'zeroValueText' => '0',
                        'salesAccount' => 'Sales - Food',
                        'cogsAccount' => 'COGS - Food',
                        'discountAccount' => 'Food Discount',
                        'description' => $menu['description'],
                        'menuImage' => $menu['image_url'] ?? 'Upload Image',
                        'flagOpenPrice' => $menu['flag_open_price'] ? 'Yes' : 'No',
                        'printZeroValue' => $menu['print_zero_value'] ? 'Yes' : 'No',
                        'themeMenuOnPos' => $menu['theme_menu_on_pos'] ?? '',
                        'notes' => $menu['notes'] ?? '',
                        // 'menuTemplates' => [
                        //     [
                        //         'menuTemplateID' => 1,
                        //         'menuTemplateName' => 'SA INCLUSIVE',
                        //         'price' => $menu['price']
                        //     ]
                        // ],
                        'menuPackages' => $menuPackages,
                        'menuExtras' => $menuExtras,
                        'menuIcons' => $menuIcons,
                        'menuTags' => $menuTags,
                        'relatedMenus' => $relatedMenus
                    ]
                ]
            ],
            'next' => null,
            'prev' => null
        ];

        return $this->response->setJSON($response);
    }

    public function addToCart()
    {
        $session = session();
        $cart = $session->get('cart') ?? [];

        $formData = $this->request->getPost();
        $package_id = $formData['package_id'] ?? null;
        $qty = (int) ($formData['qty'] ?? 1);

        if (!$package_id) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Package ID is required',
            ]);
        }

        // Ambil detail package
        $menuPackages = $this->menuPackagesModel
            ->where('package_id', $package_id)
            ->first();

        // Proses dynamic detail
        $details = [];
        foreach ($formData as $key => $value) {
            if (in_array($key, ['package_id', 'qty']) || empty($value)) continue;

            $parts = explode('_', $key);
            $item_type = $parts[0];

            $details[] = [
                'item_type' => $item_type,
                'item_id' => $value
            ];
        }

        // Cek apakah item dengan package_id dan details yang sama sudah ada
        $found = false;
        foreach ($cart as &$item) {
            if (
                $item['package_id'] === $package_id 
                // json_encode($item['details']) === json_encode($details) // ⛳ Cek isi detail sama persis
            ) {
                $item['qty'] += $qty;
                $found = true;
                break;
            }
        }
        unset($item); // << WAJIB banget biar reference aman

        // Kalau belum ditemukan, tambahkan baru
        if (!$found) {
            $cart[] = [
                'package_id' => $package_id,
                'qty' => $qty,
                'price' => $menuPackages['price'],
                'menu_id' => $menuPackages['menu_id'],
                'menu_name' => $menuPackages['package_name'],
                'details' => $details
            ];
        }

        // Hitung total
        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['qty'];
        }

        $session->set('cart', $cart);
        $session->set('cart_total', $totalPrice);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => $found ? 'Item quantity updated' : 'Item added to cart',
            'count' => count($cart),
            'total' => $totalPrice,
        ]);
    }



    public function removeFromCart()
    {
        $session = session();
        $cart = $session->get('cart');
        if (!$cart) {
            $cart = [];
        }
        $package_id = $this->request->getPost('package_id');

        // Filter out the item with the specified package_id
        $cart = array_filter($cart, function ($item) use ($package_id) {
            return $item['package_id'] != $package_id;
        });

        // Re-index the array
        $cart = array_values($cart);

        // Update the session cart
        $session->set('cart', $cart);

        // Update total price in session
        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['qty'];
        }
        $session->set('cart_total', $totalPrice);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Item removed from cart',
            'count' => count($cart),
            'total' => array_sum(array_column($cart, 'price')),
        ]);
    }

    public function updateCartQty()
    {
        $session = session();
        $cart = $session->get('cart') ?? [];

        $package_id = (string) $this->request->getPost('package_id');
        $newQty = (int) $this->request->getPost('qty');


        foreach ($cart as &$item) {
            if ($item['package_id'] === $package_id) {
                $item['qty'] = $newQty;
                break;
            }
        }
        unset($item); // 💣 wajib banget ini!

        // Sekarang aman pakai foreach lagi
        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['qty'] * $item['price'];
            if ($item['package_id'] === $package_id) {
                $itemSubtotal = $item['qty'] * $item['price'];
            }
        }

        // Simpan kembali cart
        $session->set('cart', $cart);




        $session->set('cart_total', $totalPrice);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Quantity updated',
            'package_id' => $package_id,
            'count' => count($cart),
            'item_subtotal' => $itemSubtotal ?? 0,
            'total' => $totalPrice
        ]);
    }

    public function removeCartItem()
    {
        $session = session();
        $cart = $session->get('cart') ?? [];

        $package_id = $this->request->getPost('package_id');

        if (!$package_id) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Package ID tidak valid.',
            ]);
        }

        // Hapus item dari cart
        $newCart = [];
        foreach ($cart as $item) {
            if ($item['package_id'] != $package_id) {
                $newCart[] = $item;
            }
        }

        // Simpan kembali cart baru
        $session->set('cart', $newCart);

        // Hitung ulang total
        $totalPrice = 0;
        foreach ($newCart as $item) {
            $totalPrice += $item['qty'] * $item['price'];
        }

        $session->set('cart_total', $totalPrice);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Item berhasil dihapus.',
            'count' => count($newCart),
            'total' => $totalPrice,
            'package_id' => $package_id
        ]);
    }



    public function getCart()
    {
        $session = session();
        $cart = $session->get('cart') ?? [];

        if (empty($cart)) {
            return view('pages/home/cart', [
                'cart' => [],
                'packages' => []
            ]);
        }

        // Ambil semua menu_id dari details untuk ambil detail item
        $allMenuIds = [];
        $packageMenuIds = [];

        foreach ($cart as $cartItem) {
            if (!empty($cartItem['package_id'])) {
                $packageMenuIds[] = $cartItem['package_id']; // untuk ambil image package
            }

            if (!empty($cartItem['details']) && is_array($cartItem['details'])) {
                foreach ($cartItem['details'] as $detail) {
                    if (isset($detail['item_id'])) {
                        $allMenuIds[] = $detail['item_id']; // ini untuk item detail
                    }
                }
            }
        }

        $allMenuIds = array_unique($allMenuIds);
        $packageMenuIds = array_unique($packageMenuIds);
        // dd($allMenuIds, $packageMenuIds);
        // Ambil item detail dari menu_master
        $menuItems = [];
        if (!empty($allMenuIds)) {
            $menuItemsResult = $this->menuMasterModel
                ->whereIn('menu_id', $allMenuIds)
                ->findAll();

            foreach ($menuItemsResult as $item) {
                $menuItems[$item['menu_id']] = $item;
            }
        }

        // Ambil data image dari menu_packages (berdasarkan menu_id dari paket)
        $packageImages = [];
        if (!empty($packageMenuIds)) {
            $packageResult = $this->menuPackagesModel
                ->whereIn('package_id', $packageMenuIds)
                ->findAll();

            foreach ($packageResult as $pkg) {
                $packageImages[$pkg['menu_id']] = [
                    'menu_image' => $pkg['menu_image'],
                    'package_name' => $pkg['package_name'],
                    'price' => $pkg['price'],
                ];
            }
        }

        // Gabungkan detail item dan package image ke cart
        foreach ($cart as &$cartItem) {
            // Inject item_detail ke dalam setiap detail
            foreach ($cartItem['details'] as &$detail) {
                $menuId = $detail['item_id'];
                $detail['item_detail'] = $menuItems[$menuId] ?? null;
            }

            // Inject menu_image, package_name dan price dari package
            $menuId = $cartItem['menu_id'];
            if (isset($packageImages[$menuId])) {
                $cartItem['menu_image'] = $packageImages[$menuId]['menu_image'];
                $cartItem['package_name'] = $packageImages[$menuId]['package_name'];
                $cartItem['price'] = $packageImages[$menuId]['price'];
            }

            // Tambahkan field baru: item_names (gabungan nama menu)
            $itemNames = [];
            foreach ($cartItem['details'] as $detail) {
                if (isset($detail['item_detail']['menu_name'])) {
                    $itemNames[] = $detail['item_detail']['menu_name'];
                }
            }
            $cartItem['item_names'] = implode(', ', $itemNames);
        }


        // Optional: lihat hasil
        // echo json_encode($cart); exit;

        return view('pages/home/cart', [
            'cart' => $cart,
            // 'packages' => $cart, // bisa pakai langsung sebagai $packages di view
        ]);
    }



    public function completeOrder()
    {
        $session = session();
        $orderModel = $this->ordersModel;


        $order_header = $session->get('order_header');
        $promoBannerModel = new PromoBannerModel();
        $promoBanner = $promoBannerModel->where('is_active', 1)->findAll();


        $cart = $session->get('cart');
        $order_header = $session->get('order_header');
        if (!$cart) {
            $cart = [];
        }

        $order_no = $session->get('order_no');
        // Clear cart
        $session->remove('cart');

        return view('pages/home/complete_order', [
            'order_no' => $order_no,
            'promo_banner' => $promoBanner,
        ]);
    }

    public function saveOrderHeader()
    {
        $session = session();

        // Assume header data is sent via POST request
        $provinsi = $this->request->getPost('provinsi');
        $kota     = $this->request->getPost('kota');
        $tanggal  = $this->request->getPost('tanggal');
        $jam      = $this->request->getPost('jam');
        $no_telp  = $this->request->getPost('no_telp');

        // Store order header in session
        $orderHeader = [
            'provinsi' => $provinsi,
            'kota'     => $kota,
            'tanggal'  => $tanggal,
            'jam'      => $jam,
            'no_telp'  => $no_telp
        ];

        $session->set('order_header', $orderHeader);

        // Optional: return response for debugging / confirmation
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Order header saved to session',
            'data' => $orderHeader
        ]);
    }
}
