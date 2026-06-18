public function index(Request $request) {
    $items = $this->svc->all()
        ->filter(fn($item) => 
            !$request->category_id || $item->category_id == $request->category_id
        );
    return $this->success($items);
}