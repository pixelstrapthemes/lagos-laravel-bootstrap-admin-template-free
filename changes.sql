UPDATE `users` SET `password` = '$2y$12$BtUbxrY0xfWiT6fWwT7s6eokEao3Y7fcaUyL413iOOzdFbkTCsAky', `email` = 'user@example.com', `deleted_at` = NULL WHERE `users`.`id` = 2;

-- modules table

UPDATE `modules` SET `actions` = '{\"index\":\"user.index\",\"create\":\"user.create\",\"edit\":\"user.edit\",\"destroy\":\"user.destroy\"}', `deleted_at` = NULL WHERE `modules`.`id` = 1;

UPDATE `modules` SET `actions` = '{\"index\":\"role.index\",\"create\":\"role.create\",\"edit\":\"role.edit\",\"destroy\":\"role.destroy\"}', `deleted_at` = NULL WHERE `modules`.`id` = 2;

UPDATE `modules` SET `actions` = '{\"index\":\"category.index\",\"create\":\"category.create\",\"edit\":\"category.edit\",\"destroy\":\"category.destroy\"}', `deleted_at` = NULL WHERE `modules`.`id` = 4;

UPDATE `modules` SET `actions` = '{\"index\":\"tag.index\",\"create\":\"tag.create\",\"edit\":\"tag.edit\",\"destroy\":\"tag.destroy\"}', `deleted_at` = NULL WHERE `modules`.`id` = 5;

UPDATE `modules` SET `actions` = '{\"index\":\"blog.index\",\"create\":\"blog.create\",\"edit\":\"blog.edit\",\"destroy\":\"blog.destroy\"}', `deleted_at` = NULL WHERE `modules`.`id` = 6;

UPDATE `modules` SET `actions` = '{\"index\":\"page.index\",\"create\":\"page.create\",\"edit\":\"page.edit\",\"destroy\":\"page.destroy\"}', `deleted_at` = NULL WHERE `modules`.`id` = 7;

DELETE FROM `modules` WHERE `modules`.`id` = 3;

-- permissions table 

DELETE FROM `permissions` WHERE `permissions`.`id` = 5;

DELETE FROM `permissions` WHERE `permissions`.`id` = 6;

DELETE FROM `permissions` WHERE `permissions`.`id` = 11;

DELETE FROM `permissions` WHERE `permissions`.`id` = 12;

DELETE FROM `permissions` WHERE `permissions`.`id` = 13;

DELETE FROM `permissions` WHERE `permissions`.`id` = 22;

DELETE FROM `permissions` WHERE `permissions`.`id` = 23;

DELETE FROM `permissions` WHERE `permissions`.`id` = 28;

DELETE FROM `permissions` WHERE `permissions`.`id` = 29;

DELETE FROM `permissions` WHERE `permissions`.`id` = 34;

DELETE FROM `permissions` WHERE `permissions`.`id` = 35;



--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `values` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `values`, `created_at`, `updated_at`) VALUES
(1, '{\"general\":{\"light_logo\":\"\\/assets\\/images\\/logo\\/logo_dark.png\",\"dark_logo\":\"\\/assets\\/images\\/logo\\/logo.png\",\"favicon\":\"\\/assets\\/images\\/logo\\/logo-icon.png\",\"site_name\":\"Lagos\",\"copyright_text\":\"Copyright 2025 \\u00a9 Lagos theme by pixelstrap\",\"right_side_footer\":\"Hand crafted & made with\",\"footer_icon\":\"\\/assets\\/images\\/svg\\/heart.svg\"},\"google_reCaptcha\":{\"site_key\":null,\"secret\":null,\"status\":1},\"social_login\":{\"google\":{\"google_client_id\":null,\"google_client_secret\":null,\"google_redirect_url\":null,\"google_login_status\":1},\"facebook\":{\"facebook_client_id\":null,\"facebook_client_secret\":null,\"facebook_redirect_url\":null,\"facebook_login_status\":1}}}', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

--
-- Table structure for table `landing_pages`
--

CREATE TABLE `landing_pages` (
  `id` bigint UNSIGNED NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_pages`
--

INSERT INTO `landing_pages` (`id`, `content`, `created_at`, `updated_at`) VALUES
(1, '{\"header\":{\"logo\":\"\\/frontend\\/assets\\/images\\/landing\\/landing_logo.png\",\"menus\":[\"Home\",\"Applications\",\"Frameworks\",\"Core Feature\"],\"links\":{\"text1\":\"Documentation\",\"url1\":\"https:\\/\\/docs.pixelstrap.net\\/laravel\\/lagos\\/\",\"text2\":\"Hire us\",\"url2\":\"https:\\/\\/www.pixelstrap.com\\/hire-us\"},\"btn_text\":\"Purchase Now\",\"btn_url\":\"https:\\/\\/www.pixelstrap.com\\/category\\/admin-templates\"},\"home\":{\"sub_title\":{\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/check.gif\",\"text\":\"Kick Start Your Project using\"},\"title\":\"<h2 class=\'header-title\'> Lagos-Multipurpose <span class=\'gradient-1\'>Laravel Admin<\\/span>&nbsp; Dashboard Template <\\/h2>\",\"description\":\"Lagos is Perfect Admin template for any business. it has all features and modules to create your amazing C-panel. this template for selling Default, Ecommerce etc......\",\"buttons\":{\"btn_img\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/laravel.png\",\"btn_img_url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/default-dashboard\",\"btn_text\":\"Documentation\",\"btn_url\":\"https:\\/\\/docs.pixelstrap.net\\/laravel\\/lagos\\/\"},\"main_img\":\"\\/frontend\\/assets\\/images\\/landing\\/home.png\",\"top_img\":\"\\/frontend\\/assets\\/images\\/landing\\/overview.png\",\"bottom_img\":\"\\/frontend\\/assets\\/images\\/landing\\/product.png\",\"outline_text\":\"2+ Dashboard\",\"dashboard\":{\"sub_title\":\"Popular & Sleek Design Assortment\",\"title\":\"Creative Admin layouts\",\"description\":\"We comes up with most creative and useful main general Purpose Dashboard Template\",\"banners\":[{\"title\":\"Default dashboard\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/default-dashboard\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/layout-images\\/1.jpg\"},{\"title\":\"E-Commerce dashboard\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/ecommerce-dashboard\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/layout-images\\/2.jpg\"},{\"title\":\"General widget\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/general-widget\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/layout-images\\/3.jpg\"}]}},\"application\":{\"sub_title\":\"Trending & Clean Design Collection\",\"title\":\"Fast & powerful Applications\",\"description\":\"Lagos admin template provides 3 workable application and designs of other applications.\",\"banners\":[{\"title\":\"Project\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/project-list\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/application\\/10.jpg\"},{\"title\":\"Faq\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/faq\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/application\\/8.jpg\"},{\"title\":\"Social App\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/social-app\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/application\\/1.jpg\"},{\"title\":\"To-Do\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/to-do\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/application\\/5.jpg\"},{\"title\":\"Knowledgebase\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/knowledgebase\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/application\\/2.jpg\"},{\"title\":\"File Manager\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/file-manager\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/application\\/9.jpg\"},{\"title\":\"E-commerce\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/products\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/application\\/7.jpg\"},{\"title\":\"Contacts\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/contacts\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/application\\/11.jpg\"},{\"title\":\"Chat\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/chat-private\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/application\\/12.jpg\"},{\"title\":\"Support Ticket\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/support-ticket\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/application\\/3.jpg\"},{\"title\":\"Letter Box\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/letter-box\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/application\\/4.jpg\"},{\"title\":\"Job Search\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/job-cards-view\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/application\\/6.jpg\"}]},\"frameworks\":{\"sub_title\":\"10+ frameworks available\",\"title\":\"Latest Evolutions in Different Frameworks\",\"description\":\"Various Editions of the Lagos Admin Template Available in Laravel\",\"banners\":[{\"title\":\"Laravel 12\",\"description\":\"For all additional libraries, including Lumen, only the latest major release receives bug fixes\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/laravel.png\"},{\"title\":\"Bootstrap 5x\",\"description\":\"To make designing simpler we have used bootstrap, which provides pre-made classes with styles attached to it.\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/bootstrap.png\"},{\"title\":\"CSS\",\"description\":\"Along with the bootstrap css, It was necessary to use css files to implement functionalities along with scss files.\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/css.png\"},{\"title\":\"Sass\",\"description\":\"We have used sass. It allows us to use things like variables , inline imports and many other things.\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/sass.png\"},{\"title\":\"Blade\",\"description\":\"Blade is the simple, yet powerful templating engine provided with Laravel. popular PHP templating engines\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/blade.png\"},{\"title\":\"Jquery\",\"description\":\"While creating your custom website you might need small components like range sliders, buttons etc.\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/nojquery.png\"},{\"title\":\"layouts\",\"description\":\"Considering multiple uses for our theme, many type of settings have been used to create multiple page layouts.\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/layout.png\"},{\"title\":\"NPM\",\"description\":\"A package manager and a software register but it\'s also a place where developers can find code packages.\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/npm.png\"},{\"title\":\"Vite\",\"description\":\"A modern frontend build tool that provides an extremely fast development and bundles your code for production\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/vite.png\"},{\"title\":\"Forms\",\"description\":\"Many forms styles and functionalities related to it has been included in this theme.\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/forms.png\"},{\"title\":\"Tables\",\"description\":\"We need a way to display table, and to do that we have included tables, and customization options for them as well.\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/table.png\"},{\"title\":\"UI Kites\",\"description\":\"It doesn\'t end here, explore the theme and discovery many amazing applications inside it.\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/icon\\/laravel\\/uikits.png\"}],\"support_line_img\":\"\\/frontend\\/assets\\/images\\/landing\\/customers\\/line.png\",\"customer_support\":[{\"svg_img\":\"\\/frontend\\/assets\\/images\\/landing\\/customers\\/1.svg\",\"title\":\"178+ creative pages\"},{\"svg_img\":\"\\/frontend\\/assets\\/images\\/landing\\/customers\\/2.svg\",\"title\":\"Email templates\"},{\"svg_img\":\"\\/frontend\\/assets\\/images\\/landing\\/customers\\/3.svg\",\"title\":\"Super easy to deploy\"},{\"svg_img\":\"\\/frontend\\/assets\\/images\\/landing\\/customers\\/4.svg\",\"title\":\"Customer 24*7Support\"}]},\"core_feature\":{\"sub_title\":\"Why you choose Lagos\",\"title\":\"Presenting our Fundamental Attributes\",\"description\":\"Discover myriad incredible features in Lagos admin template, with responsive cleanliness. Utilizing SCSS 7-1 tire folder structure.\",\"banners\":[{\"title\":\"Bootstrap 5\",\"description\":\"Cloud ui is built with latest version of bootstrap 5\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/bold.svg\"},{\"title\":\"Seamless Coding\",\"description\":\"very carefully and our code is W3C validated\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/code.svg\"},{\"title\":\"Easy to Customize\",\"description\":\"Our Template is easy to do any required changes.\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/settings.svg\"},{\"title\":\"Lots of Table Example\",\"description\":\"We made sure that you get lots of table options to choose\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/layout.svg\"},{\"title\":\"Multiple File Uploads\",\"description\":\"Option to upload more than one file at one time\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/upload-cloud.svg\"},{\"title\":\"Calendar Design\",\"description\":\"We have included Calendar application with Material art\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/calendar.svg\"},{\"title\":\"Gallery Options\",\"description\":\"Included gallery options for you to showcase products\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/image.svg\"},{\"title\":\"Editors\",\"description\":\"Options to select the editors that you are comfortable with\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/cpu.svg\"},{\"title\":\"Owl carousel\",\"description\":\"Create a beautiful responsive carousel\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/sliders.svg\"},{\"title\":\"Fully responsive\",\"description\":\"100% fully responsive layout, displaying well on any size.\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/airplay.svg\"},{\"title\":\"Data visualization\",\"description\":\"A lot of customized chart libraries\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/codepen.svg\"},{\"title\":\"Support\",\"description\":\"We are always here as your support for any minor queries.\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/help-circle.svg\"},{\"title\":\"Color templates\",\"description\":\"Dark and light templates available\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/aperture.svg\"},{\"title\":\"Clean design\",\"description\":\"Our template with clean and attractive design\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/trash-2.svg\"},{\"title\":\"3000s of icons\",\"description\":\"Over 3000+ icons to choose in our theme\",\"svg_icon\":\"\\/frontend\\/assets\\/fonts\\/feather\\/droplet.svg\"}],\"design_assortment\":{\"sub_title\":\"Popular & Sleek Design Assortment\",\"title\":\"Opt for Sandbox, economize time and funds.\",\"description\":\"We comes up with most creative and useful main general Purpose Dashboard Template\",\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/mi1.png\",\"content\":[{\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/faq\\/puzzle.png\",\"main_text\":\"Color and Font Variety Choices\",\"sub_text\":\"Effortlessly modify colors and fonts, or select from available choices.\"},{\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/faq\\/pen-tool.png\",\"main_text\":\"Impressive Attributes & Components\",\"sub_text\":\"Loaded with captivating features and elements to craft attractive pages.\"},{\"image\":\"\\/frontend\\/assets\\/images\\/landing\\/faq\\/pen-tool1.png\",\"main_text\":\"Contemporary Portfolio Arrangements\",\"sub_text\":\"Easily generate and uphold a visually striking and influential portfolio.\"}]}},\"footer\":{\"logo\":\"\\/frontend\\/assets\\/images\\/logo\\/logo_light.png\",\"text\":\"If you like our products, Please Rate Us\",\"left_btn_text\":\"Check Now\",\"left_btn_url\":\"http:\\/\\/127.0.0.1:8000\\/login\",\"middle_btn_text\":\"Buy Now\",\"middle_btn_url\":\"https:\\/\\/www.pixelstrap.com\\/category\\/admin-templates\",\"right_btn_text\":\"Our Portfolio\",\"right_btn_url\":\"https:\\/\\/www.pixelstrap.com\\/category\\/admin-templates\"}}', '2025-06-13 04:49:06', '2025-06-13 04:49:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `landing_pages`
--
ALTER TABLE `landing_pages`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `landing_pages`
--
ALTER TABLE `landing_pages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `name`, `actions`, `created_at`, `updated_at`, `deleted_at`) VALUES
(8, 'settings', '{"index":"setting.index","edit":"setting.edit"}', NULL, NULL, NULL),
(9, 'landingPage', '{"index":"landingPage.index","edit":"landingPage.edit"}', NULL, NULL, NULL);

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(36, 'setting.index', 'web', NULL, NULL),
(37, 'setting.edit', 'web', NULL, NULL),
(38, 'landingPage.index', 'web', NULL, NULL),
(39, 'landingPage.edit', 'web', NULL, NULL);


--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(36, 1),
(37, 1),
(38, 1),
(39, 1);