<?php
    namespace System\Libraries;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= $item['name']; ?> | <?= $settings['name']; ?></title>
    
    
    <meta name="description" content="<?= strip_tags($item['description']); ?>" />
    <meta name="keywords" content="khóa học chứng khoán, học đầu tư, <?= $name; ?>, học phân tích kỹ thuật, đầu tư tài chính" />
    <meta property="og:title" content="<?= $item['name']; ?> | <?= $settings['name']; ?>">
    <meta property="og:description" content="<?= strip_tags($item['description']); ?>">
    <meta property="og:url" content="<?= base_url('blog/detail/' . $item['slug']); ?>">
    <meta property="og:type" content="article">
    <meta property="og:image" content="<?= public_url(option('upload_folder') . 'blog/' . $item['picture']); ?>">
    <link rel="canonical" href="<?= base_url('blog/detail/' . $item['slug']); ?>" />

    <?php
        Render::block('head', [
            'layout' => 'default',
            'settings' => $settings
        ]);
    ?>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <style>
        #mCSB_1_container {
            height: 100%;
        }
        
        .content-html ul, .content-html li {
            list-style: disc;
            margin-left: 1rem;
            padding-left: 1rem;
            color: #656565;
        }
    </style>
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BlogPosting",
      "headline": "<?= $item['name']?>",
      "image": "<?= public_url(option('upload_folder') . 'blog/' . $item['picture']); ?>",
      "author": {
        "@type": "Person",
        "name": "<?= $item['created_by']?>"
      },
      "publisher": {
        "@type": "EducationOrganization",
        "name": "<?= $settings['name']?>",
        "logo": {
          "@type": "ImageObject",
          "url": "<?= public_url(option('upload_folder') . 'settings/' . $settings['logo']); ?>"
        }
      },
      "datePublished": "<?= $item['created']; ?>",
      "dateModified": "<?= $item['modified']; ?>"
    }
    
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Trang chủ",
          "item": "<?= base_url(); ?>"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "<?= $item['term_name']; ?>",
          "item": "<?= base_url('blog'); ?>"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "<?= $item['name']; ?>",
          "item": "<?= base_url('blog/detail/' . $item['slug']); ?>"
        }
      ]
    }
    </script>
</head>
<body>

        <!--========== HEADER ==========-->
        <?php
            Render::block('header', [
                'layout' => 'layout_1',
                'active' => 'blog',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== SWIPER SLIDER ==========-->

        <div class="container g-padding-y-80--xs g-padding-y-125--sm">
            <div class="row g-hor-centered-row--md g-row-col--5 g-margin-b-60--xs g-margin-b-100--md">
                <div class="col-md-6 g-hor-centered-row__col" style="vertical-align: top">
                    <div class="col-md-12 g-margin-b-60--md mb-4 md:pr-16">
                        <div class="wow fadeInLeft" data-wow-duration=".3" data-wow-delay=".2s" style="visibility: visible;">
                            <img class="img-responsive" src="<?= option('upload_folder'); ?>blog/<?= $item['picture']; ?>" alt="<?= $item['name']; ?>">
                        </div>
                    </div>
                    <div class="row col-md-12 ">
                        <ul class="list-unstyled col-xs-6 g-ul-li-tb-5--xs g-margin-b-20--xs g-margin-b-0--sm">
                            <li><i class="g-font-size-12--xs g-color--primary g-margin-r-10--xs ti-timer"></i><?= date("d/m/Y", strtotime($item['created'])); ?></li>
                        </ul>
                        <ul class="list-unstyled col-xs-6 g-ul-li-tb-5--xs">
                            <li><i class="g-font-size-12--xs g-color--primary g-margin-r-10--xs ti-eye"></i><?= $item['view']; ?></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 g-hor-centered-row__col" style="vertical-align: top">
                    <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2"><?= $item['term_name']; ?></p>
                    <h1 class="g-font-size-32--xs g-font-size-36--sm g-margin-b-25--xs g-font-family--playfair"><?= $item['name']; ?></h1>
                    <p class="g-font-size-18--sm content-html"><?= nl2br($item['description']); ?></p>
                </div>
            </div>
            
            <div class="g-text-center--xs g-margin-b-40--xs">
                <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2 g-margin-b-25--xs"><?= $item['term_name']; ?></p>
                <h2 class="g-font-size-32--xs g-font-size-36--md g-font-family--playfair">Tin tức liên quan</h2>
            </div>
            
            <?php if(!empty($relatedItems)): ?>
                <div class="swiper my-product-swiper">
              <div class="swiper-wrapper">
                
                <!-- Slide 1 -->
                <?php foreach($relatedItems as $relatedItem): ?>
                    <?php
                        if($relatedItem['link'] == null){
                            $link = base_url('blog/detail/' . $relatedItem['slug']);
                        } else {
                            $link = $relatedItem['link'];
                        }
                    ?>
                    <a href="<?= $link; ?>">
                        <div class="swiper-slide product-card">
                          <article>
                                <div class="aspect-ratio aspect-4-3">
                                    <img loading="lazy" class="img-responsive" src="<?= option('upload_folder'); ?>blog/<?= $relatedItem['picture']; ?>" alt="<?= $relatedItem['name']; ?>" title="<?= $relatedItem['name']; ?>">
                                </div>
                                <div class="g-bg-color--white g-box-shadow__dark-lightest-v2 g-padding-x-20--xs g-padding-y-20--xs">
                                    <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--primary g-letter-spacing--2"><?= $item['term_name']; ?></p>
                                    <h4 class="g-font-size-18--xs g-letter-spacing--1" title="<?= $relatedItem['name']; ?>"><a href="<?= $link; ?>" class="text-truncate-2-lines"><?= $relatedItem['name']; ?></a></h4>
                                    <div class="text-truncate-2-lines"><?= $relatedItem['description']; ?></div>
                                </div>
                            </article>
                        </div>
                    </a>
                <?php endforeach; ?>
              </div>
            </div>
            <?php else: ?>
                <div class="flex justify-center">
                   <span class="g-color--primary">Hiện tại chưa có tin tức liên quan!</span> 
                </div>
            <?php endif; ?>
        </div>
        <!--========== END SWIPER SLIDER ==========-->

        <!--========== PAGE CONTENT ==========-->
        
        
        
        <script>
          const swiper = new Swiper('.my-product-swiper', {
            loop: true,
            slidesPerView: 2,
            spaceBetween: 20,
            breakpoints: {
              768: {
                slidesPerView: 2, // Mobile
              },
              1024: {
                slidesPerView: 4, // Desktop
              }
            }
          });
        </script>

        <?php
            Render::block('footer', [
                'layout' => 'default',
                'active' => 'blog',
                'settings' => $settings,
                'phones' => $phones,
                'socials' => $socials,
                ]);
        ?>

    </body>
</html>

