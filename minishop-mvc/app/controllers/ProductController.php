<?php
declare(strict_types=1);

/** Controller mỏng: đọc request → hỏi Model → giao View. Không có SQL, không có HTML. */
final class ProductController extends Controller
{
    private ProductModel $products;

    public function __construct()
    {
        $this->products = new ProductModel();
    }

    // GET /products
    public function index(): void
    {
        $q    = trim((string)($_GET['q'] ?? ''));
        $sort = array_key_exists($_GET['sort'] ?? '', ProductModel::SORTS) ? $_GET['sort'] : 'newest';
        $page = max(1, (int)($_GET['page'] ?? 1));

        $result = $this->products->search($q, $sort, $page, config('per_page'));
        $this->view('products/index', ['title' => 'Sản phẩm', 'q' => $q, 'sort' => $sort] + $result);
    }

    // GET /products/{id}
    public function show(string $id): void
    {
        $product = $this->findOr404($id);
        $this->view('products/show', ['title' => $product->name(), 'product' => $product]);
    }

    // … create/store/edit/update/destroy: Giai đoạn 6 …

    /** Dùng chung cho show/edit/update/destroy: id sai hoặc không có → 404. */
    private function findOr404(string $rawId): Product
    {
        $id      = $this->toId($rawId);
        $product = $id ? $this->products->find($id) : null;
        if ($product === null) {
            abort(404, 'Sản phẩm không tồn tại.');
        }
        return $product;
    }
}