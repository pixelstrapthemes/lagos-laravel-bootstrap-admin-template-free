<?php

namespace Database\Seeders;

use App\Models\LandingPage;
use Illuminate\Database\Seeder;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        $baseName = config('app.name');
        $app_url = env('APP_URL');
        $content = [
            'header' => [
                'logo' => "/frontend/assets/images/landing/landing_logo.png",
                "menus" => [
                    "Home",
                    "Applications",
                    "Frameworks",
                    "Core Feature",
                ],
                'links' => [
                    'text1' => "Documentation",
                    'url1' => "https://docs.pixelstrap.net/laravel/lagos/",
                    'text2' => "Hire us",
                    'url2' => "https://www.pixelstrap.com/hire-us",
                ],
                'btn_text' => "Purchase Now",
                'btn_url' => "https://www.pixelstrap.com/category/admin-templates",
            ],
            'home' => [
                'sub_title' => [
                    'image' => "/frontend/assets/images/landing/check.gif",
                    'text' => "Kick Start Your Project using",
                ],
                'title' => "<h2 class='header-title'> {$baseName}-Multipurpose <span class='gradient-1'>Laravel Admin</span>&nbsp; Dashboard Template </h2>",
                'description' => "{$baseName} is Perfect Admin template for any business. it has all features and modules to create your amazing C-panel. this template for selling Default, Ecommerce etc......",
                'buttons' => [
                    'btn_img' => "/frontend/assets/images/landing/icon/laravel/laravel.png",
                    'btn_img_url' => "{$app_url}/admin/default-dashboard",
                    'btn_text' => "Documentation",
                    'btn_url' => "https://docs.pixelstrap.net/laravel/lagos/",
                ],
                'main_img' => "/frontend/assets/images/landing/home.png",
                'top_img' => "/frontend/assets/images/landing/overview.png",
                'bottom_img' => "/frontend/assets/images/landing/product.png",
                'outline_text' => "2+ Dashboard",

                'dashboard' => [
                    'sub_title' => "Popular & Sleek Design Assortment",
                    'title' => "Creative Admin layouts",
                    'description' => "We comes up with most creative and useful main general Purpose Dashboard Template",
                    'banners' => [
                        [
                            'title' => "Default dashboard",
                            'url' => "{$app_url}/admin/default-dashboard",
                            'image' => "/frontend/assets/images/landing/layout-images/1.jpg",
                        ],
                        [
                            'title' => "E-Commerce dashboard",
                            'url' => "{$app_url}/admin/ecommerce-dashboard",
                            'image' => "/frontend/assets/images/landing/layout-images/2.jpg",
                        ],
                        [
                            'title' => "General widget",
                            'url' => "{$app_url}/admin/general-widget",
                            'image' => "/frontend/assets/images/landing/layout-images/3.jpg",
                        ],
                    ],
                ],
            ],
            'application' => [
                'sub_title' => "Trending & Clean Design Collection",
                'title' => "Fast & powerful Applications",
                'description' => "{$baseName} admin template provides 3 workable application and designs of other applications.",
                'banners' => [
                    [
                        'title' => "Project",
                        'url' => "{$app_url}/admin/project-list",
                        'image' => "/frontend/assets/images/landing/application/10.png"
                    ],
                    [
                        'title' => "Faq",
                        'url' => "{$app_url}/admin/faq",
                        'image' => "/frontend/assets/images/landing/application/8.png",
                    ],
                    [
                        'title' => "Social App",
                        'url' => "{$app_url}/admin/social-app",
                        'image' => "/frontend/assets/images/landing/application/1.png",
                    ],
                    [
                        'title' => "To-Do",
                        'url' => "{$app_url}/admin/to-do",
                        'image' => "/frontend/assets/images/landing/application/5.png",
                    ],
                    [
                        'title' => "Knowledgebase",
                        'url' => "{$app_url}/admin/knowledgebase",
                        'image' => "/frontend/assets/images/landing/application/2.png",
                    ],
                    [
                        'title' => "File Manager",
                        'url' => "{$app_url}/admin/file-manager",
                        'image' => "/frontend/assets/images/landing/application/9.png",
                    ],
                    [
                        'title' => "E-commerce",
                        'url' => "{$app_url}/admin/products",
                        'image' => "/frontend/assets/images/landing/application/7.png",
                    ],
                    [
                        'title' => "Contacts",
                        'url' => "{$app_url}/admin/contacts",
                        'image' => "/frontend/assets/images/landing/application/11.png",
                    ],
                    [
                        'title' => "Chat",
                        'url' => "{$app_url}/admin/chat-private",
                        'image' => "/frontend/assets/images/landing/application/12.png",
                    ],
                    [
                        'title' => "Support Ticket",
                        'url' => "{$app_url}/admin/support-ticket",
                        'image' => "/frontend/assets/images/landing/application/3.png",
                    ],
                    [
                        'title' => "Letter Box",
                        'url' => "{$app_url}/admin/letter-box",
                        'image' => "/frontend/assets/images/landing/application/4.png",
                    ],
                    [
                        'title' => "Job Search",
                        'url' => "{$app_url}/admin/job-cards-view",
                        'image' => "/frontend/assets/images/landing/application/6.png",
                    ],
                ],
            ],
            'frameworks' => [
                'sub_title' => "10+ frameworks available",
                'title' => "Latest Evolutions in Different Frameworks",
                'description' => "Various Editions of the {$baseName} Admin Template Available in Laravel",
                'banners' => [
                    [
                        'title' => "Laravel 12",
                        'description' => "For all additional libraries, including Lumen, only the latest major release receives bug fixes",
                        'image' => "/frontend/assets/images/landing/icon/laravel/laravel.png",
                    ],
                    [
                        'title' => "Bootstrap 5x",
                        'description' => "To make designing simpler we have used bootstrap, which provides pre-made classes with styles attached to it.",
                        'image' => "/frontend/assets/images/landing/icon/laravel/bootstrap.png",
                    ],
                    [
                        'title' => "CSS",
                        'description' => "Along with the bootstrap css, It was necessary to use css files to implement functionalities along with scss files.",
                        'image' => "/frontend/assets/images/landing/icon/laravel/css.png",
                    ],
                    [
                        'title' => "Sass",
                        'description' => "We have used sass. It allows us to use things like variables , inline imports and many other things.",
                        'image' => "/frontend/assets/images/landing/icon/laravel/sass.png",
                    ],
                    [
                        'title' => "Blade",
                        'description' => "Blade is the simple, yet powerful templating engine provided with Laravel. popular PHP templating engines",
                        'image' => "/frontend/assets/images/landing/icon/laravel/blade.png",
                    ],
                    [
                        'title' => "Jquery",
                        'description' => "While creating your custom website you might need small components like range sliders, buttons etc.",
                        'image' => "/frontend/assets/images/landing/icon/laravel/nojquery.png",
                    ],
                    [
                        'title' => "layouts",
                        'description' => "Considering multiple uses for our theme, many type of settings have been used to create multiple page layouts.",
                        'image' => "/frontend/assets/images/landing/icon/laravel/layout.png",
                    ],
                    [
                        'title' => "NPM",
                        'description' => "A package manager and a software register but it's also a place where developers can find code packages.",
                        'image' => "/frontend/assets/images/landing/icon/laravel/npm.png",
                    ],
                    [
                        'title' => "Vite",
                        'description' => "A modern frontend build tool that provides an extremely fast development and bundles your code for production",
                        'image' => "/frontend/assets/images/landing/icon/laravel/vite.png",
                    ],
                    [
                        'title' => "Forms",
                        'description' => "Many forms styles and functionalities related to it has been included in this theme.",
                        'image' => "/frontend/assets/images/landing/icon/laravel/forms.png",
                    ],
                    [
                        'title' => "Tables",
                        'description' => "We need a way to display table, and to do that we have included tables, and customization options for them as well.",
                        'image' => "/frontend/assets/images/landing/icon/laravel/table.png",
                    ],
                    [
                        'title' => "UI Kites",
                        'description' => "It doesn't end here, explore the theme and discovery many amazing applications inside it.",
                        'image' => "/frontend/assets/images/landing/icon/laravel/uikits.png",
                    ],
                ],
                'support_line_img' => "/frontend/assets/images/landing/customers/line.png",
                'customer_support' => [
                    [
                        'svg_img' => "/frontend/assets/images/landing/customers/1.svg",
                        'title' => "178+ creative pages",
                    ],
                    [
                        'svg_img' => "/frontend/assets/images/landing/customers/2.svg",
                        'title' => "Email templates",
                    ],
                    [
                        'svg_img' => "/frontend/assets/images/landing/customers/3.svg",
                        'title' => "Super easy to deploy",
                    ],
                    [
                        'svg_img' => "/frontend/assets/images/landing/customers/4.svg",
                        'title' => "Customer 24*7Support",
                    ],
                ],
            ],
            'core_feature' => [
                'sub_title' => "Why you choose {$baseName}",
                'title' => "Presenting our Fundamental Attributes",
                'description' => "Discover myriad incredible features in {$baseName} admin template, with responsive cleanliness. Utilizing SCSS 7-1 tire folder structure.",
                'banners' => [
                    [
                        'title' => "Bootstrap 5",
                        'description' => "Cloud ui is built with latest version of bootstrap 5",
                        'svg_icon' => "/frontend/assets/fonts/feather/bold.svg",
                    ],
                    [
                        'title' => "Seamless Coding",
                        'description' => "very carefully and our code is W3C validated",
                        'svg_icon' => "/frontend/assets/fonts/feather/code.svg",
                    ],
                    [
                        'title' => "Easy to Customize",
                        'description' => "Our Template is easy to do any required changes.",
                        'svg_icon' => "/frontend/assets/fonts/feather/settings.svg",
                    ],
                    [
                        'title' => "Lots of Table Example",
                        'description' => "We made sure that you get lots of table options to choose",
                        'svg_icon' => "/frontend/assets/fonts/feather/layout.svg",
                    ],
                    [
                        'title' => "Multiple File Uploads",
                        'description' => "Option to upload more than one file at one time",
                        'svg_icon' => "/frontend/assets/fonts/feather/upload-cloud.svg",
                    ],
                    [
                        'title' => "Calendar Design",
                        'description' => "We have included Calendar application with Material art",
                        'svg_icon' => "/frontend/assets/fonts/feather/calendar.svg",
                    ],
                    [
                        'title' => "Gallery Options",
                        'description' => "Included gallery options for you to showcase products",
                        'svg_icon' => "/frontend/assets/fonts/feather/image.svg",
                    ],
                    [
                        'title' => "Editors",
                        'description' => "Options to select the editors that you are comfortable with",
                        'svg_icon' => "/frontend/assets/fonts/feather/cpu.svg",
                    ],
                    [
                        'title' => "Owl carousel",
                        'description' => "Create a beautiful responsive carousel",
                        'svg_icon' => "/frontend/assets/fonts/feather/sliders.svg",
                    ],
                    [
                        'title' => "Fully responsive",
                        'description' => "100% fully responsive layout, displaying well on any size.",
                        'svg_icon' => "/frontend/assets/fonts/feather/airplay.svg",
                    ],
                    [
                        'title' => "Data visualization",
                        'description' => "A lot of customized chart libraries",
                        'svg_icon' => "/frontend/assets/fonts/feather/codepen.svg",
                    ],
                    [
                        'title' => "Support",
                        'description' => "We are always here as your support for any minor queries.",
                        'svg_icon' => "/frontend/assets/fonts/feather/help-circle.svg",
                    ],
                    [
                        'title' => "Color templates",
                        'description' => "Dark and light templates available",
                        'svg_icon' => "/frontend/assets/fonts/feather/aperture.svg",
                    ],
                    [
                        'title' => "Clean design",
                        'description' => "Our template with clean and attractive design",
                        'svg_icon' => "/frontend/assets/fonts/feather/trash-2.svg",
                    ],
                    [
                        'title' => "3000s of icons",
                        'description' => "Over 3000+ icons to choose in our theme",
                        'svg_icon' => "/frontend/assets/fonts/feather/droplet.svg",
                    ],
                ],
                'design_assortment' => [
                    'sub_title' => "Popular & Sleek Design Assortment",
                    'title' => "Opt for Sandbox, economize time and funds.",
                    'description' => "We comes up with most creative and useful main general Purpose Dashboard Template",
                    'image' => "/frontend/assets/images/landing/mi1.png",
                    'content' => [
                        [
                            'image' => "/frontend/assets/images/landing/faq/puzzle.png",
                            'main_text' => "Color and Font Variety Choices",
                            'sub_text' => "Effortlessly modify colors and fonts, or select from available choices.",
                        ],
                        [
                            'image' => "/frontend/assets/images/landing/faq/pen-tool.png",
                            'main_text' => "Impressive Attributes & Components",
                            'sub_text' => "Loaded with captivating features and elements to craft attractive pages.",
                        ],
                        [
                            'image' => "/frontend/assets/images/landing/faq/pen-tool1.png",
                            'main_text' => "Contemporary Portfolio Arrangements",
                            'sub_text' => "Easily generate and uphold a visually striking and influential portfolio.",
                        ],
                    ],
                ],
            ],
            'footer' => [
                'logo' => "/frontend/assets/images/logo/logo_light.png",
                'text' => "If you like our products, Please Rate Us",
                'left_btn_text' => "Check Now",
                'left_btn_url' => "{$app_url}/login",
                'middle_btn_text' => "Buy Now",
                'middle_btn_url' => "https://www.pixelstrap.com/category/admin-templates",
                'right_btn_text' => "Our Portfolio",
                'right_btn_url' => "https://www.pixelstrap.com/category/admin-templates",

            ],
        ];
        LandingPage::updateOrCreate(['content' => $content]);
    }
}
