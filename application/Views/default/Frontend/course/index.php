<?php
    namespace System\Libraries;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Khóa học | <?= $settings['name']; ?></title>
    <?php
        Render::block('head', [
            'layout' => 'default',
            'settings' => $settings
        ]);
    ?>
    <style>
        #mCSB_1_container {
            height: 100%;
        }
        
    </style>
</head>
<body>

        <!--========== HEADER ==========-->
        <?php
            Render::block('header', [
                'layout' => 'default',
                'active' => 'course',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== SWIPER SLIDER ==========-->
        <div class="js__parallax-window" style="background: url(<?= option('upload_folder'); ?>1920x1080/06.jpg) 50% 0 no-repeat fixed;">
            <div class="g-container--md g-text-center--xs g-padding-y-150--xs">
                <div class="g-margin-b-60--xs">
                    <h1 class="g-font-size-40--xs g-font-size-50--sm g-font-size-70--md g-color--white g-letter-spacing--1 g-margin-b-30--xs">Khóa học</h1>
                    <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--white-opacity g-letter-spacing--2">Chương trình đào tạo tại <?= $settings['name']; ?></p>
                </div>
                <a href="#js__scroll-to-section">
                    <span class="s-icon s-icon--md s-icon--white-brd g-radius--circle ti-angle-double-down"></span>
                </a>
            </div>
        </div>
        
        <div id="js__scroll-to-section" class="container g-padding-y-80--xs g-padding-y-125--sm">
            <div class="g-text-center--xs g-margin-b-80--xs">
               <form method="GET" action="<?= base_url($slug); ?>">
                    <div class="row g-margin-b-20--xs g-margin-b-20--md">
                        <div class="col-sm-6 g-margin-b-30--xs g-margin-b-0--md">
                            <input type="text" name="q" class="form-control s-form-v4__input" placeholder="Nhập từ khóa..." value="<?= $keyword; ?>">
                        </div>
                        <div class="col-sm-6">
                            <div class="row g-margin-b-50--xs g-margin-b-50--md">
                                <div class="col-sm-6 g-margin-b-30--xs g-margin-b-0--md">
                                    <select name="term_id" class="form-control s-form-v4__input">
                                        <option value="default">Chọn thể loại</option>
                                        <?php foreach($categories as $category):?>
                                            <option value="<?= $category['id'];?>" <?= $category_id == $category['id'] ? 'selected' : ''; ?>><?= $category['name'];?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                                <div class="col-sm-6 g-margin-b-30--xs g-margin-b-0--md">
                                    <select name="sort" class="form-control s-form-v4__input">
                                        <option value="default" <?= $sort == 'default' ? 'selected' : ''; ?>>Mặc định</option>
                                        <option value="sort_new"<?= $sort == 'sort_new' ? 'selected' : ''; ?>>Mới nhất</option>
                                        <option value="sort_price_asc"<?= $sort == 'sort_price_asc' ? 'selected' : ''; ?>>Giá thấp đến cao</option>
                                        <option value="sort_price_desc"<?= $sort == 'sort_price_desc' ? 'selected' : ''; ?>>Giá cao đến thấp</option>
                                        <option value="sort_view"<?= $sort == 'sort_view' ? 'selected' : ''; ?>>Xem nhiều nhất</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="g-text-center--xs">
                        <button type="submit" class="text-uppercase s-btn s-btn--md s-btn--primary-bg g-radius--50 g-padding-x-40--xs g-margin-b-20--xs">Hiển thị kết quả</button>
                    </div>
                </form>
            </div>
            <div class="row">
                <?php if(!empty($items['data'])):?>
                    <?php foreach($items['data'] as $item): ?>
                        <div class="col-md-3 col-sm-6 col-xs-12 g-margin-b-30--xs g-margin-b-0--md">
                            <a href="<?= base_url($slug . '/detail/' . $item['slug']); ?>">
                                <!-- News -->
                                <article>
                                    <div class="aspect-ratio aspect-4-3">
                                        <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>course/<?= $item['picture']; ?>" alt="<?= $item['name']; ?>" title="<?= $item['name']; ?>">
                                    </div>
                                    <div class="g-bg-color--white g-box-shadow__dark-lightest-v2 g-padding-x-20--xs g-padding-y-20--xs">
                                        <p class="g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--1"><?= number_format($item['price'] - $item['price'] * $item['discount'] / 100); ?>đ</p>
                                        <h2 class="g-font-size-18--xs g-letter-spacing--1" title="<?= $item['name']; ?>"><a href="<?= base_url($slug . '/detail/' . $item['slug']); ?>" class="text-truncate-2-lines"><?= $item['name']; ?></a></h2>
                                        <div class="text-truncate-2-lines"><?= $item['description']; ?></div>
                                    </div>
                                </article>
                                <!-- End News -->
                            </a>
                        </div>
                    <?php endforeach;?>
                <?php else: ?>
                    <div class="col-sm-12 g-margin-b-30--xs g-margin-b-0--md g-text-center--xs">
                        <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2">Không tìm thấy kết quả phù hợp!!!</p>
                    </div>
                <?php endif;?>
                
            </div>
            
            <?php if (!empty($items['data'])): ?>
            <?php if ($items['is_next'] == true || $paged > 1): ?>
                <ul class="pagination justify-content-center">
                    <?php
                        // Lấy trang hiện tại, mặc định là 1 nếu không có
                        $currentPage = isset($paged) ? (int)$paged : 1;
                        $slug = rtrim($slug_pagination, '/'); // Đảm bảo không có '/' ở cuối
                        $isNext = isset($items['is_next']) && $items['is_next'] == 1;
        
                        // Tính toán trang bắt đầu và kết thúc
                        $startPage = max(1, $currentPage - 2); // Hiển thị tối đa 2 trang trước
                        $endPage = $isNext ? $currentPage + 1 : $currentPage; // Hiển thị chỉ 1 trang sau
        
                        // Hàm xây dựng URL với các tham số $_GET và đường dẫn '/paged/{page}/'
                        function build_pagination_url($slug, $page)
                        {
                            // Lấy tất cả các tham số hiện có từ $_GET
                            $query_params = $_GET;
        
                            // Loại bỏ tham số 'paged' nếu có để tránh trùng lặp
                            unset($query_params['paged']);
        
                            // Xây dựng chuỗi truy vấn từ các tham số còn lại
                            $query_string = http_build_query($query_params);
        
                            // Xây dựng URL phân trang với đường dẫn '/paged/{page}/'
                            $url = base_url(rtrim($slug, '/'). '/paged/' . $page . '/') ;
        
                            // Thêm chuỗi truy vấn nếu có
                            if (!empty($query_string)) {
                                $url .= '?' . $query_string;
                            }
        
                            return $url;
                        }
                        ?>
                    <!-- Hiển thị trang đầu nếu cần -->
                    <?php if($currentPage > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= htmlspecialchars(build_pagination_url($slug, $currentPage - 1)); ?>">
                                    Trước
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if ($startPage > 1): ?>
                        <li class="page-item"> 
                            <a class="page-link" href="<?= htmlspecialchars(build_pagination_url($slug, 1)); ?>">
                                1
                            </a>
                        </li> 
                        <?php if ($startPage > 2): ?>
                            <span>...</span>
                        <?php endif; ?>
                    <?php endif; ?>
        
                    <!-- Hiển thị các trang ở giữa -->
                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <?php if ($i == $currentPage): ?>
                            <li class="page-item disabled"> 
                                <span class="page-link">
                                    <?= $i; ?>
                                </span>
                            </li>
                        <?php else: ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= htmlspecialchars(build_pagination_url($slug, $i)); ?>">
                                    <?= $i; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endfor; ?>
        
                    <!-- Hiển thị nút "Next" -->
                    <?php if ($isNext): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= htmlspecialchars(build_pagination_url($slug, $currentPage + 1)); ?>">
                                Sau
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>
        </div>
        <!--========== END SWIPER SLIDER ==========-->

        <!--========== PAGE CONTENT ==========-->
       

        <?php
            Render::block('footer', [
                'layout' => 'default',
                'active' => 'course',
                'socials' => $socials,
                'settings' => $settings,
                'phones' => $phones
                ]);
        ?>

        <!--========== JAVASCRIPTS (Load javascripts at bottom, this will reduce page load time) ==========-->
        <?= \System\Libraries\Render::renderAsset('footer', 'frontend') ?> <script>
          window.addEventListener('DOMContentLoaded', () => {
            const section = document.getElementById('js__scroll-to-section');
            if (section) {
              section.scrollIntoView({ behavior: 'smooth' });
            }
          });
        </script>

    </body>
</html>

