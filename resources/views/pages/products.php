<section class="section product-section">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="badge">Sản phẩm bán chạy</span>
                <h2>Khám phá hệ sinh thái Fanimation</h2>
                <p class="section-lead">Lọc theo nhu cầu để tìm chiếc quạt hoàn hảo cho không gian của bạn.</p>
            </div>
            <button class="btn btn-reset" id="resetFilters">Đặt lại bộ lọc</button>
        </div>
        <form class="filter-form" id="filterForm">
            <div class="form-group">
                <label>Từ khóa</label>
                <input type="search" name="search" placeholder="Nhập tên sản phẩm, công nghệ...">
            </div>
            <div class="form-group">
                <label>Danh mục</label>
                <select name="category">
                    <option value="">Tất cả</option>
                    <?php foreach ($filters['categories'] as $category): ?>
                        <option value="<?= htmlspecialchars($category) ?>"><?= htmlspecialchars(ucfirst($category)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Dòng sản phẩm</label>
                <select name="type">
                    <option value="">Tất cả</option>
                    <?php foreach ($filters['types'] as $type): ?>
                        <option value="<?= htmlspecialchars($type) ?>"><?= htmlspecialchars($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Thương hiệu</label>
                <select name="brand">
                    <option value="">Tất cả</option>
                    <?php foreach ($filters['brands'] as $brand): ?>
                        <option value="<?= htmlspecialchars($brand) ?>"><?= htmlspecialchars($brand) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Màu sắc</label>
                <select name="color">
                    <option value="">Tất cả</option>
                    <?php foreach ($filters['colors'] as $color): ?>
                        <option value="<?= htmlspecialchars($color) ?>"><?= htmlspecialchars($color) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Giá tối thiểu (VND)</label>
                <input type="number" name="min_price" min="0" max="50000000" step="1000">
            </div>
            <div class="form-group">
                <label>Giá tối đa (VND)</label>
                <input type="number" name="max_price" min="0" max="100000000" step="1000">
            </div>
            <button type="submit" class="btn btn-primary submit-filter">Áp dụng</button>
        </form>

        <div id="productGroups"></div>
    </div>
</section>
