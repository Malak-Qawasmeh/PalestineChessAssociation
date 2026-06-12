-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 02, 2026 at 11:05 PM
-- Server version: 8.0.45-0ubuntu0.24.04.1
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `chess`
--

-- --------------------------------------------------------

--
-- Table structure for table `adv`
--

CREATE TABLE `adv` (
  `id` int NOT NULL,
  `topic` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `img` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `adv`
--

INSERT INTO `adv` (`id`, `topic`, `img`) VALUES
(2, 'اهلا بكم في موقنا الرسمي للجمعية', '249542178_image_upload_1776508198.jpg'),
(4, 'التسجيل في دورات تعليم الشطرنج', '547367268_image_upload_1776503432.jpg'),
(5, 'مكان البطولة في مقر جمعية فلسطين للشطرنج الكائن في الخليل-الحرس-عمارة الطويل', '1212022329_image_upload_1776503370.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `sort` int DEFAULT NULL,
  `del` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `name`, `sort`, `del`) VALUES
(1, 'تكتيكات مسجلة', 3, 1),
(2, 'تعلم تكتيك', 4, 0),
(3, 'النوادي', 6, 0),
(4, 'فيديوهات تعليمية', 7, 0),
(5, 'كتب تعليمية', 5, 0),
(6, 'مواعيد بطولات', 3, 0),
(7, 'نتائج بطولات', 2, 0),
(8, 'أخبار', 1, 0),
(10, 'تعلم اساسيات شطرنج', 12, 0);

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `sort` int NOT NULL DEFAULT '1',
  `del` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`id`, `name`, `sort`, `del`) VALUES
(1, 'الخليل', 1, 0),
(2, 'بيت لحم', 1, 0),
(3, 'القدس', 1, 0),
(4, 'رام الله', 1, 0),
(5, 'سلفيت', 1, 0),
(6, 'نابلس', 1, 0),
(7, 'قلقيلية', 1, 0),
(8, 'طوباس', 1, 0),
(9, 'جنين', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int NOT NULL,
  `publish_datetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `docs` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `iframe_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `category_id` int DEFAULT NULL,
  `by_user_id` int DEFAULT NULL,
  `deleted_status` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `publish_datetime`, `title`, `img`, `docs`, `description`, `iframe_url`, `category_id`, `by_user_id`, `deleted_status`) VALUES
(1, '2026-03-20 11:32:10', 'نتائج بطولة المرحوم الدكتور أسامة النجار', '506509279_image_upload_1776532470.jpg', NULL, 'نتائج بطولة المرحوم الدكتور أسامة النجار للشطرنج السريع 2026 🇵🇸\r\nفي أجواء تنافسية مميزة وروح رياضية عالية، اختُتمت البطولة بمشاركة واسعة من لاعبي ولاعبات محافظة الخليل ، برعاية رجل الاعمال رفيق ابو منشار و بالتعاون مع ملتقى ال التميمي \r\n✨ نتائج بطولة الذكور (أفضل 10):\r\n🥇 محمد ناجي سدر\r\n🥈 إياس إسلام الأيوبي\r\n🥉 أسيد إسلام الأيوبي\r\n4️⃣ شادي سامي أبو شامة\r\n5️⃣ بشار هاشم الأطرش\r\n6️⃣ بشار علاء التميمي\r\n7️⃣ باسل مأمون راشد\r\n8️⃣ محمد أبو حميد\r\n9️⃣ أحمد منتصر المحتسب\r\n🔟 حازم بسام الهشلمون\r\n👑 نتائج بطولة الإناث (أفضل 5):\r\n🥇 تقوى امجد الحموري\r\n🥈 مريم محمد حسين\r\n🥉 رندة ناجي سدر\r\n4️⃣ رؤى امجد الحموري\r\n5️⃣ ميرا جهاد أبو رجب\r\n⚖️♟️ تكريم الحكام:\r\nكل الشكر والتقدير للحكام الذين ساهموا في إنجاح البطولة وتحكيمها بكل احترافية:\r\n•الحكم محمد القواسمي\r\n•الحكم عبدالله الخطيب\r\n• الحكم أسامة القواسمي\r\n• الحكم أحمد وزوز\r\n• الحكمة سعاد الحداد\r\n• الحكمة ملك القواسمي\r\n👏 جهودكم كانت أساسية في إخراج البطولة بهذا المستوى المميز', NULL, 7, 2, 0),
(2, '2026-03-20 11:32:28', 'بطولة المرحوم الدكتور أسامة النجار ', '1560576480_image_upload_1776533866.jpg', NULL, 'سيكون اليوم الأربعاء (آخر يوم للتسجيل)للمشاركة في بطولة المرحوم الدكتور أسامة النجار \r\nوستقام البطولة الساعة التاسعة صباحاً من يوم السبت الموافق 2026/04/04  في (قاعة لافيردا)في منطقة بئر المحجر', NULL, 6, 2, 0),
(3, '2026-03-20 11:32:37', 'بطولة “كش ملك” التنشيطية 🇵🇸', '2088689081_image_upload_1776534034.jpg', NULL, '🏆 إنجازات جديدة لجمعية فلسطين للشطرنج في بطولة “كش ملك” التنشيطية 🇵🇸\r\nتحت إشراف الاتحاد الفلسطيني للشطرنج، وبتنظيم نادي شباب رام الله،  اختُتمت بطولة “كش ملك” التنشيطية للشطرنج ♟️، والتي شهدت مشاركة واسعة تجاوزت 60 لاعبًا ولاعبة من مختلف الفئات العمرية، في أجواء تنافسية اتسمت بالروح الرياضية العالية والأداء المميز.\r\nوقد سجّل لاعبو جمعية فلسطين للشطرنج حضورًا قويًا في البطولة، حيث تمكن أبطال الجمعية من حصد المركزين الأول والثاني 🏆👏، لتكون منصة التتويج من نصيب لاعبي الجمعية.\r\nوجاءت النتائج على النحو التالي:\r\n🥇 المركز الأول: البطل ماجد الطل ♟️\r\n🥈 المركز الثاني: البطل نضال حماد ♟️\r\nويؤكد هذا الإنجاز استمرار تألق جمعية فلسطين للشطرنج في البطولات المحلية، وحضور لاعبيها الدائم في المراكز المتقدمة🇵🇸♟️', NULL, 7, 2, 0),
(4, '2026-03-20 11:37:27', 'بطولة نادي الأمير للشطرنج في نابلس ♟️🎉', '1691129182_image_upload_1776534772.jpg', NULL, 'تحت إشراف الاتحاد الفلسطيني للشطرنج، وبتنظيم من نادي الأمير للشطرنج، أُقيمت اليوم الحمعة الموافق 13\\2\\2025 بطولة نادي الأمير للشطرنج في نابلس ♟️🎉\r\nحيث تمكّن اللاعب محمود رضوان من حصد المركز الأول بعد أداء مميز ومنافسة قوية.\r\nكما نالت اللاعبة آلاء دوابشة لقب أفضل لاعبة في البطولة، تقديرًا لمستواها اللافت خلال المباريات.\r\nكل التوفيق للأبطال، ومزيدًا من التألق في البطولات القادمة ♟️💪🏻', NULL, 7, 2, 0),
(5, '2026-03-14 16:17:12', 'كتب تعليم الشطرنج للمبتدئين ', '1396835321_image_upload_1776535313.jpg', '79942076_image_upload_1776535313.jpg', 'يمكنك تطوير مهاراتك البسيطة من هذا الكتاب', NULL, 5, 3, 0),
(6, '2026-03-14 16:22:31', 'نمط الشوكة', '1755550306_image_upload_1776534667.png', NULL, 'تعلم كيف يتم نقل الحركات', 'https://livetactics.chessbase.com', 2, 2, 0),
(7, '2026-03-19 20:14:45', 'كتب تعلم رياضة الشطرنج', '2080644569_image_upload_1776535370.jpeg', '1506841159_image_upload_1776535370.jpeg', 'نشط دماغك وانطلق الى عالم الشطرنج', NULL, 5, 3, 0),
(8, '2026-03-10 10:56:32', 'الشطرنج من الالف الى الياء', '696247913_image_upload_1776535438.jpeg', '742731576_image_upload_1776535438.jpeg', 'الشطرنج من الالف الى الياء .. قواعد اساسية للانطلاق', NULL, 5, 1, 0),
(9, '2026-03-10 11:04:07', ' كيف تتعلّم الشطرنج وتعلّمه', '1971600570_image_upload_1776535572.jpg', '367425747_image_upload_1776535572.jpg', 'هذا الكتاب هو دليل مبسّط يجمع بين تعليم أساسيات لعبة الشطرنج وتقديم محتوى ممتع حولها . لا يقتصر على شرح القواعد فقط ، بل يبدأ بتعريف القارئ على طريقة تحريك القطع وفهم قوانين اللعبة ، ثم ينتقل تدريجيًا إلى استراتيجيات التفكير والتخطيط ، مثل السيطرة على الرقعة ، حماية الملك ، واستغلال أخطاء الخصم .\r\nالكتاب يحاول تبسيط الشطرنج للمبتدئين وجعله سهل الفهم ، وفي نفس الوقت يعطي لمحات تساعد اللاعب على التطور ، من خلال أمثلة وأفكار تكتيكية تعزز مهارة اتخاذ القرار أثناء اللعب . كما يضم جانبًا ثقافيًا ممتعًا يتحدث عن تاريخ الشطرنج وقصص وأساطير مرتبطة به ، إضافة إلى مواقف ومباريات مشهورة تحمل أفكارًا ذكية وغريبة ، ليجمع بين التعليم والمتعة في آن واحد .', NULL, 5, 1, 0),
(10, '2026-03-10 22:27:22', 'الاستراتيجيات والتكتيك في الشطرنج', '1474804333_image_upload_1776535737.jpg', '1595180743_image_upload_1776535737.jpg', 'الاستراتيجيات والتكتيك في الشطرنج هو انتقال لمرحلة متقدمة في عالم الشطرنج', NULL, 5, 1, 0),
(11, '2026-03-26 08:27:10', 'أساسيات في الشطرنج', '11406110_image_upload_1776535827.webp', '2051176509_image_upload_1776535827.webp', 'عالم الاذكياء لتعلم اساسيات الشطرنج للمبتدئين', NULL, 5, 1, 0),
(12, '2026-03-27 09:41:26', 'تعلم نقلات القطع بالشطرنج', '1499901264_image_upload_1776535503.jpeg', '356109162_image_upload_1776535503.jpeg', 'من هنا يمكنك البدأ .. تعلم ما هي القطع والنقلات', NULL, 5, 1, 0),
(13, '2026-03-09 14:01:59', 'كتاب اساسيات الشطرنج', '993762418_image_upload_1776535257.jpg', '1513918443_image_upload_1776535257.jpg', 'تعلم اساسيات الشطرنج', NULL, 5, 1, 0),
(14, '2026-03-09 18:00:19', 'بطولة “المميزون” في مقر الجمعية في الخليل', '1560842865_image_upload_1776535094.jpg', NULL, ' نظّمت جمعية فلسطين للشطرنج يوم الجمعة 23.1.2026 بطولة “المميزون” في مقر الجمعية في الخليل، بمشاركة لاعبين ولاعبات من مختلف الأعمار والمستويات.\r\n🕐 نظام البطولة: رابيد 10+2\r\n🏅 البطولة مصنفة محليًا\r\nوقد أسفرت النتائج عن تتويج الأبطال التاليين:\r\n🥇 المركز الأول: حسن راشد بالعلامة الكاملة 7/7\r\n🥈 المركز الثاني: محمد الشريف\r\n🥉 المركز الثالث: باسل راشد\r\n👑 أفضل لاعبة: رؤى الحموري\r\nكل التقدير للمشاركين والمشاركات، ونبارك للفائزين على أدائهم الرائع وروحهم الرياضية العالية!\r\nترقبوا المزيد من البطولات القادمة 💪🏻♟️⁩', NULL, 7, 3, 0),
(15, '2026-03-09 18:00:59', 'لغز ضغط الحصان', '738854652_image_upload_1776535000.png', NULL, 'في هذا اللغز، يتمحور “ضغط الحصان” حول وجود الحصان في مربع مركزي قوي يمنحه قدرة على التحكم بعدة مربعات مؤثرة في نفس الوقت، مما يقيّد حركة قطع الخصم ويمنحه أفضلية تكتيكية. الفكرة الأساسية للتعامل مع هذا الضغط ليست تجاهله، بل كسره بشكل مباشر عبر ضرب المركز أو إجبار الحصان على التحرك إلى مربع أضعف. لذلك تأتي نقلة مثل d4 كحل مثالي، لأنها تهاجم المركز وتفتح المجال لقطعك، وفي نفس الوقت تجبر الحصان على فقدان موقعه المتقدم. عندما يتحرك الحصان، تقل سيطرته ويصبح تأثيره محدودًا، وبذلك تتحول الأفضلية إليك. هذا النوع من المواقف يعلّم أن قوة الحصان لا تأتي من قيمته فقط، بل من موقعه، وأن أفضل طريقة لإضعافه هي سحب هذه الميزة منه.', NULL, 2, 3, 0),
(16, '2026-03-09 18:01:14', 'بطولة \" المميزون \"', '527804571_image_upload_1776535167.jpg', NULL, 'تدعوكم جمعية فلسطين للشطرنج ل بطولة \" المميزون \" :\r\n✅️ يوم الجمعة 23.1.2026\r\n✅️بطولة رابيد\r\n✅️الوقت 2 + 10\r\n✅️الساعة 1:30 بعد الظهر \r\n✅️الرسوم 15 شيكل\r\n✅️البطولة مصنفة محليّاً\r\n✅️يوجد كأس للمركز الأول 🏆🥇 \r\nوميدالية لكل من المركز الثاني 🏅 \r\nوالمركز الثالث 🏅\r\n✅️مكان البطولة في مقر جمعية فلسطين للشطرنج الكائن في الخليل-الحرس-عمارة الطويل-الطابق الرابع ', NULL, 6, 3, 0);

-- --------------------------------------------------------

--
-- Table structure for table `site_info`
--

CREATE TABLE `site_info` (
  `id` int NOT NULL,
  `info_key` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `info_value` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `site_info`
--

INSERT INTO `site_info` (`id`, `info_key`, `info_value`) VALUES
(1, 'about', 'الموقع عبارة عن واجهة اعلانية لجميع فلسطين للشطرنج'),
(2, 'goal', 'تعليم الشطرنج على اوسع نطاق في المجتمع الفلسطيني وعمل بطولات محلية ومتابع اللاعبين '),
(3, 'team', ''),
(4, 'audience', ''),
(5, 'facebook', ''),
(6, 'telegram', ''),
(7, 'whatsapp', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `fname` varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `lname` varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `img` varchar(55) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `password` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `city_id` int DEFAULT NULL,
  `address` text,
  `latitude` varchar(20) DEFAULT NULL,
  `longitude` varchar(20) DEFAULT NULL,
  `account_type` int NOT NULL DEFAULT '2' COMMENT '1.admin 2.participant',
  `deleted_status` tinyint(1) NOT NULL DEFAULT '0',
  `special_role` varchar(50) DEFAULT NULL,
  `global_title` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fname`, `lname`, `img`, `phone`, `password`, `city_id`, `address`, `latitude`, `longitude`, `account_type`, `deleted_status`, `special_role`, `global_title`) VALUES
(1, 'الياس', 'محمود', NULL, '0568222222', '13f4afaff1316760072f042aec3d08052e6076d803af8d4fff5538e395b79808', 1, 'دورا', '32.22503900', '35.26097300', 2, 0, NULL, NULL),
(2, 'محمد', 'احمد', '58_17_788eafd00f32c5e7619edefd535f0d70.webp', '0568111111', '28c89b18a5135fb7f4bdcf29970605f583ba11d51dd1a31dc1cd29ecd637b7ef', 6, 'رفيديا', NULL, NULL, 2, 0, NULL, NULL),
(3, 'الموقع', 'مدير', '1464856074_image_upload_1742427982.png', '0568000000', '2b0bae663cd34b55dafa63a2431c469f69ddcdc14410538c67cddd90d80d0551', 1, 'عين سارة', '32.22503900', '35.26097300', 1, 0, NULL, NULL),
(4, 'محمد', 'زياد', '1512702655_image_upload_1742428079.jpeg', '0565000222', 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855', 2, NULL, NULL, NULL, 2, 0, NULL, NULL),
(5, 'نذير', 'خالد', '774236061_image_1776695267.jpg', '0567232323', '91a73fd806ab2c005c13b4dc19130a884e909dea3f72d46e30266fe1a1f588d8', 3, 'شعفاط', NULL, NULL, 1, 0, 'player', 'بطل العالم'),
(6, 'sss', 'ssss', NULL, '0568000051', '6f3121a6584bc15261db29a4077ca057436546ae978593d583b233ba0b6ebd0e', 5, '', NULL, NULL, 2, 0, NULL, NULL),
(7, 'لللل', 'لللل', NULL, '0568000220', '521c26cc721c879b1048963cb0a02fc53aac2ba5d99bfdddba2cfa5284972475', 3, 'للل', NULL, NULL, 2, 0, NULL, NULL),
(8, 'yyy', 'yyy', NULL, '0568003400', 'de441edfc8a1f10647a48eea713a9dc8117c8d5ad1d0d9d669408ed6362847be', 4, 'yyy', NULL, NULL, 2, 0, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adv`
--
ALTER TABLE `adv`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_post_category_id` (`category_id`),
  ADD KEY `fk_post_by_user_id` (`by_user_id`);

--
-- Indexes for table `site_info`
--
ALTER TABLE `site_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loginname` (`phone`),
  ADD KEY `users_city_id` (`city_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adv`
--
ALTER TABLE `adv`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `site_info`
--
ALTER TABLE `site_info`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `fk_post_by_user_id` FOREIGN KEY (`by_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_post_category_id` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_city_id` FOREIGN KEY (`city_id`) REFERENCES `city` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
