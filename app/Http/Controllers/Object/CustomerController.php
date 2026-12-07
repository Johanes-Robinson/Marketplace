<?php

namespace App\Http\Controllers\Object;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $products = $this->productQuery()
            ->when($search, fn ($query) => $query->where('Productname', 'LIKE', "%{$search}%"))
            ->latest('product_catalogs.created_at')
            ->get();

        $categories = $this->categories();
        $notifications = Auth::user()->notifications()->latest()->take(10)->get();
        $cartCount = DB::table('carts')->where('BuyerID', Auth::user()->custom_id)->sum('Quantity');
        $chatUnread = Conversation::unreadCountForUser(Auth::user()->custom_id);

        return view('Dashboard.customer_dashboard', compact('products', 'categories', 'notifications', 'cartCount', 'chatUnread'));
    }

    public function searchSuggestions(Request $request)
    {
        $query = $request->query('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $suggestions = $this->productQuery()
            ->where('Productname', 'LIKE', "%{$query}%")
            ->limit(5)
            ->get();

        return response()->json($suggestions);
    }

    public function products(Request $request)
    {
        $query = $request->query('search');
        $products = $this->productQuery()
            ->when($query, fn ($productsQuery) => $productsQuery->where('Productname', 'LIKE', "%{$query}%"))
            ->latest('product_catalogs.created_at')
            ->paginate(12)
            ->withQueryString();

        return view('Customer_case.search_products', compact('products', 'query'));
    }

    public function productsByCategory(string $category)
    {
        $categoryMap = [
            'agrobisnis' => 'Agrobisnis',
            'perikanan' => 'Perikanan',
            'pertambangan' => 'Pertambangan',
            'aplikasi' => 'Aplikasi',
            'arsitektur' => 'Arsitektur',
            'desain-interior' => 'Desain Interior',
            'dkv' => 'DKV',
            'desain-produk' => 'Desain Produk',
            'fashion' => 'Fashion',
            'film-video' => 'Film & Video',
            'fotografi' => 'Fotografi',
            'jasa-dagang' => 'Jasa & Dagang',
            'kriya-craft' => 'Kriya/Craft',
            'kuliner' => 'Kuliner',
            'musik' => 'Musik',
            'pendidikan' => 'Pendidikan',
            'penerbitan' => 'Penerbitan',
            'periklanan' => 'Periklanan',
            'seni-pertunjukan' => 'Seni Pertunjukan',
            'seni-rupa' => 'Seni Rupa',
            'tv-radio' => 'TV & Radio',
        ];

        $categoryName = $categoryMap[$category] ?? Str::of($category)->replace('-', ' ')->title()->toString();
        $query = $categoryName;

        $products = $this->productQuery()
            ->where('ProductCategory', $categoryName)
            ->latest('product_catalogs.created_at')
            ->paginate(12);

        return view('Customer_case.search_products', compact('products', 'query', 'categoryName'));
    }

    public function showProduct(string $productId)
    {
        $product = $this->productQuery()
            ->where('product_catalogs.ProductID', $productId)
            ->firstOrFail();

        $inCart = DB::table('carts')
            ->where('BuyerID', Auth::user()->custom_id)
            ->where('ProductID', $productId)
            ->exists();

        return view('Customer_case.product_description', compact('product', 'inCart'));
    }

    public function markAllNotificationsAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi sudah dibaca.');
    }

    public function markNotificationAsRead(string $id)
    {
        $notification = Auth::user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;

        if ($url) {
            return redirect($url);
        }

        return back()->with('success', 'Notifikasi sudah dibaca.');
    }

    private function productQuery()
    {
        return DB::table('product_catalogs')
            ->leftJoin('product_supplies', function ($join) {
                $join->on('product_supplies.ProductID', '=', 'product_catalogs.ProductID')
                    ->on('product_supplies.ShopID', '=', 'product_catalogs.ShopID');
            })
            ->leftJoin('shops', 'product_catalogs.ShopID', '=', 'shops.ShopID')
            ->select(
                'product_catalogs.ProductID',
                'product_catalogs.Productname',
                'product_catalogs.ProductDescription',
                'product_catalogs.ProductCategory',
                'product_catalogs.PictureURL',
                DB::raw('COALESCE(product_supplies.Price, 0) as Price'),
                DB::raw('COALESCE(product_supplies.Quantity, 0) as Stock'),
                'shops.ShopID',
                'shops.SellerID',
                'shops.Shopname'
            );
    }

    private function categories(): array
    {
        return [
            ['name' => 'Agrobisnis', 'icon' => 'AG'],
            ['name' => 'Perikanan', 'icon' => 'PR'],
            ['name' => 'Pertambangan', 'icon' => 'PT'],
            ['name' => 'Aplikasi', 'icon' => 'AP'],
            ['name' => 'Arsitektur', 'icon' => 'AR'],
            ['name' => 'Desain Interior', 'icon' => 'DI'],
            ['name' => 'DKV', 'icon' => 'DK'],
            ['name' => 'Desain Produk', 'icon' => 'DP'],
            ['name' => 'Fashion', 'icon' => 'FS'],
            ['name' => 'Film & Video', 'icon' => 'FV'],
            ['name' => 'Fotografi', 'icon' => 'FG'],
            ['name' => 'Jasa & Dagang', 'icon' => 'JD'],
            ['name' => 'Kriya/Craft', 'icon' => 'KC'],
            ['name' => 'Kuliner', 'icon' => 'KL'],
            ['name' => 'Musik', 'icon' => 'MS'],
            ['name' => 'Pendidikan', 'icon' => 'PD'],
            ['name' => 'Penerbitan', 'icon' => 'PB'],
            ['name' => 'Periklanan', 'icon' => 'PK'],
            ['name' => 'Seni Pertunjukan', 'icon' => 'SP'],
            ['name' => 'Seni Rupa', 'icon' => 'SR'],
            ['name' => 'TV & Radio', 'icon' => 'TR'],
        ];
    }
}
