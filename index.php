<!DOCTYPE html>
<html lang="en-US">

    <?php
    include './headerLink.php';
    ?>
    <body class="home wp-singular page-template page-template-qi-full-width page-template-qi-full-width-php page page-id-2231 wp-embed-responsive wp-theme-qi qi-addons-for-elementor-premium-1.0 qodef-qi--no-touch qi-addons-for-elementor-1.5.4  qodef-content-grid-1300 qodef-content-behind-header qodef-header--standard qodef-header-appearance--none qodef-content--behind-header qodef-mobile-header--standard qode-essential-addons-1.4.6 qodef-custom-cursor-images qode-essential-addons-premium-1.0 theme-qi qi-1.0.10 qode-export-1.0 qodef-header-standard--center qodef-search--covers-header elementor-default elementor-kit-5 elementor-page elementor-page-2231" itemscope itemtype="https://schema.org/WebPage">

        <div id="qodef-page-wrapper" class="">
            <?php
            include './header.php';
            ?>
            <div id="qodef-page-outer">
                <div id="qodef-page-inner" class="qodef-content-full-width">
                    <main id="qodef-page-content" class="qodef-grid qodef-layout--columns  qodef-gutter--huge">
                        <div class="qodef-grid-inner">
                            <div class="qodef-grid-item qodef-page-content-section">
                                <div data-elementor-type="wp-page" data-elementor-id="2231" class="elementor elementor-2231">
                                    <section class="elementor-section elementor-top-section elementor-element elementor-element-acb632b elementor-section-full_width elementor-section-height-min-height elementor-section-content-middle elementor-section-height-default elementor-section-items-middle qodef-elementor-content-no" data-id="acb632b" data-element_type="section">
                                        <div class="elementor-container elementor-column-gap-default">
                                            <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-cf404ae qodef-sticky-column--no" data-id="cf404ae" data-element_type="column">
                                                <div class="elementor-widget-wrap elementor-element-populated">
                                                    <div class="elementor-element elementor-element-ac30799 qodef-navigation-together--bottom elementor-widget elementor-widget-qi_addons_for_elementor_premium_fixed_project_slider" data-id="ac30799" data-element_type="widget" data-widget_type="qi_addons_for_elementor_premium_fixed_project_slider.default">
                                                        <div class="elementor-widget-container">
                                                            <?php
                                                            include './admin/DB.php';

                                                            $sql = "SELECT * FROM company ORDER BY `order` ASC";
                                                            $result = $conn->query($sql);
                                                            $total = $result->num_rows;
                                                            $counter = 1;
                                                            ?>
                                                            <div class="qodef-shortcode qodef-m  qodef-qi-fixed-project-slider qodef-qi-fixed-project-slider-responsive--768 ">
                                                                <div class="qodef-m-holder">
                                                                    <div class="qodef-qi-grid qodef-qi-swiper-container  qodef-navigation--together qodef-navigation-alignment--flex-end     qodef-navigation--hover-move" data-options="{&quot;direction&quot;:&quot;horizontal&quot;,&quot;slidesPerView&quot;:1,&quot;spaceBetween&quot;:0,&quot;spaceBetweenTablet&quot;:0,&quot;spaceBetweenMobile&quot;:0,&quot;effect&quot;:&quot;&quot;,&quot;loop&quot;:true,&quot;autoplay&quot;:false,&quot;centeredSlides&quot;:false,&quot;speed&quot;:&quot;4000&quot;,&quot;speedAnimation&quot;:&quot;800&quot;,&quot;outsideNavigation&quot;:&quot;yes&quot;,&quot;outsidePagination&quot;:&quot;no&quot;,&quot;unique&quot;:&quot;1&quot;,&quot;partialValue&quot;:0.5,&quot;disablePartialValue&quot;:&quot;768&quot;}">
                                                                        <div class="swiper-wrapper">
                                                                            <?php while ($row = $result->fetch_assoc()) { ?>
                                                                                <div class="qodef-e-item-image qodef-e swiper-slide">
                                                                                    <div class="qodef-e-inner">
                                                                                        <a href="portfolio-item/apartment/index.html" target="_self">
                                                                                            <div class="qodef-e-images-holder">
                                                                                                <img 
                                                                                                    decoding="async"
                                                                                                    width="1124"
                                                                                                    height="660"
                                                                                                    src="./admin/<?php echo $row['image']; ?>"
                                                                                                    class="attachment-full size-full"
                                                                                                    />                                                                          <!--<img fetchpriority="high" decoding="async" width="1123" height="660" src="./assets/img/home-main-image-1.jpg" class="attachment-full size-full" alt="a" srcset="./assets/img/home-main-image-1.jpg" sizes="(max-width: 1123px) 100vw, 1123px" />-->			
                                                                                            </div>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            <?php } ?>

                                                                        </div>
                                                                    </div>
                                                                    <div class="qodef-swiper-together-nav">
                                                                        <div class="qodef-swiper-together-inner">
                                                                            <div class="swiper-button-prev swiper-button-outside swiper-button-prev-1"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="47.125px" height="35.125px" viewBox="-364.5 156 47.125 35.125" xml:space="preserve">
                                                                                <line fill="none" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" x1="-319.003" y1="173.614" x2="-363.003" y2="173.614"></line>
                                                                                <polyline fill="none" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" points="-346.827,189.789   -363.003,173.614 -346.827,157.439 "></polyline>
                                                                                </svg></div>
                                                                            <div class="swiper-button-next swiper-button-outside swiper-button-next-1"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="47.125px" height="35.125px" viewBox="-364.5 156 47.125 35.125" xml:space="preserve">
                                                                                <line fill="none" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" x1="-363.003" y1="173.614" x2="-319.003" y2="173.614"></line>
                                                                                <polyline fill="none" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" points="-335.179,157.439   -319.003,173.614 -335.179,189.789 "></polyline>
                                                                                </svg></div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="qodef-m-items-holder">
                                                                        <div class="qodef-qi-grid qodef-qi-swiper-container  qodef-navigation--together qodef-navigation-alignment--flex-end     qodef-navigation--hover-move qodef-m-items-slider" data-options="{&quot;direction&quot;:&quot;horizontal&quot;,&quot;slidesPerView&quot;:1,&quot;spaceBetween&quot;:0,&quot;spaceBetweenTablet&quot;:0,&quot;spaceBetweenMobile&quot;:0,&quot;effect&quot;:&quot;fade&quot;,&quot;loop&quot;:true,&quot;autoplay&quot;:false,&quot;centeredSlides&quot;:false,&quot;speed&quot;:&quot;4000&quot;,&quot;speedAnimation&quot;:&quot;800&quot;,&quot;outsideNavigation&quot;:&quot;no&quot;,&quot;outsidePagination&quot;:&quot;no&quot;,&quot;unique&quot;:&quot;1&quot;,&quot;partialValue&quot;:0,&quot;disablePartialValue&quot;:&quot;&quot;}">
                                                                            <?php
                                                                            $result = $conn->query($sql);
                                                                            $counter = 1;
                                                                            ?>
                                                                            <div class="swiper-wrapper">
                                                                                <?php while ($row = $result->fetch_assoc()) { ?>
                                                                                    <div class="qodef-e-item-textual qodef-e swiper-slide">
                                                                                        <div class="qodef-e-inner">
                                                                                            <h1 class="qodef-e-title">
                                                                                                <?php echo $row['heading']; ?></h1>
                                                                                            <div class="qodef-e-text">
                                                                                                <?php echo $counter . '/' . $total; ?><br>
                                                                                                <?php echo ($row['subheading']); ?>	</div>
                                                                                            <div class="qodef-e-button-holder">
                                                                                                <a class="qodef-shortcode qodef-m  qodef-qi-button qodef-html--link qodef-layout--textual qodef-type--standard   qodef-icon--right qodef-hover--icon-move-horizontal-short   qodef-text-underline qodef-underline--left qodef-button-underline-draw" href="compnay-details?id=<?php echo $row['id']; ?>" target="_self">	<span class="qodef-m-text">View project</span>	</a>		</div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <?php $counter++;
                                                                                } ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="elementor-element elementor-element-bec08a5 elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-qi_addons_for_elementor_premium_social_links" data-id="bec08a5" data-element_type="widget" data-settings="{&quot;_position&quot;:&quot;absolute&quot;}" data-widget_type="qi_addons_for_elementor_premium_social_links.default">
                                                        <div class="elementor-widget-container">
                                                            <div class="qodef-shortcode qodef-m  qodef-qi-social-links qodef-layout--textual qodef-direction--horizontal    qodef-label-position--left  qodef--links-underline-hover">
                                                                <div class="qodef-m-content">
                                                                    <div class="qodef-m-items-holder">
                                                                        <a href="" target="_blank">
                                                                            <span class="qodef-m-social-item">
                                                                                Fb                        </span>
                                                                        </a>
                                                                        <a href="" target="_blank">
                                                                            <span class="qodef-m-social-item">
                                                                                Tw                        </span>
                                                                        </a>
                                                                        <a href="" target="_blank">
                                                                            <span class="qodef-m-social-item">
                                                                                In                        </span>
                                                                        </a>
                                                                        <a href="" target="_blank">
                                                                            <span class="qodef-m-social-item">
                                                                                Bh                        </span>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>		</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        </div>
                    </main>
                </div><!-- close #qodef-page-inner div from header.php -->
            </div><!-- close #qodef-page-outer div from header.php -->
        </div><!-- close #qodef-page-wrapper div from header.php -->

        <?php
        include './footerLink.php';
        ?>
    </body>

</html>
