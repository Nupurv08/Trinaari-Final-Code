-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 20, 2026 at 03:48 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `trinaari_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jewellery`
--

CREATE TABLE `jewellery` (
  `ID` int(11) NOT NULL,
  `Product_Name` varchar(255) NOT NULL,
  `SKU_ID` varchar(50) NOT NULL,
  `Selling_Price` decimal(10,2) DEFAULT NULL,
  `Image_URL` text DEFAULT NULL,
  `product_type` varchar(50) NOT NULL,
  `Colour` varchar(30) DEFAULT NULL,
  `material` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `is_new` tinyint(1) DEFAULT 0,
  `is_offer` tinyint(1) DEFAULT 0,
  `offer_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jewellery`
--

INSERT INTO `jewellery` (`ID`, `Product_Name`, `SKU_ID`, `Selling_Price`, `Image_URL`, `product_type`, `Colour`, `material`, `Description`, `is_new`, `is_offer`, `offer_price`) VALUES
(2, 'Imperial Bloom Studs', 'TRN-JWL-JHM-001', 349.00, 'TNR-J001.webp', 'Jewelry', '(pale yellow-cream)', 'Alloy, Enamel, Gold Plating', 'These floral stylish earrings from Trinaari are beautiful and easy to style. They come in soft pastel yellow and blush pink colors, which give a fresh and feminine look. You can wear them with any outfit to add a nice, beautiful touch.', 0, 0, 0.00),
(3, 'Pearl Harmony Drops', 'TRN-JWL-NCK-002', 849.00, 'TNR-J002.webp', 'Jewelry', 'Gold (antique gold ya bright g', 'Alloy, Gold Plating', 'Elevate your festive and wedding look with these stunning royal jhumka earrings from Trinaari. Made with detailed detailing and a rich antique gold finish, this pair beautifully blends traditional craftsmanship with stylish elegance.', 0, 0, NULL),
(4, 'Celestial Pearl Hoops', 'TRN-JWL-BNG-003', 199.00, 'TNR-J003.webp', 'Jewelry', '  cream Golden', 'Gold Plating', 'With organically shaped pearl-finish panels framed in a rich gold-tone border, this pair blends contemporary design with classic charm. The layered structure is improved with textured gold elements in between, adding depth and artistic detailing.', 0, 0, NULL),
(5, 'Evil Eye Radiance Bracelet', 'TRN-JWL-MTK-004', 249.00, 'TNR-J004.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Minimal yet meaningful, this beautiful gold bracelet from Trinaari is designed to blend style with symbolism. With a delicate gold chain and a striking blue evil eye centerpiece, this piece adds a subtle charm to your everyday look.', 0, 0, NULL),
(6, 'Moonlit Majesty Necklace', 'TRN-JWL-ANK-005', 199.00, 'TNR-J005.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Made in a polished gold-tone finish with deep black enamel accents, the contrast creates a bold and modern aesthetic. The smooth curved crescent wraps beautifully around the star element, giving the piece a celestial and graceful appeal.', 0, 0, NULL),
(7, 'Golden Horizon Pendant', 'TRN-JWL-FLR-006', 349.00, 'TNR-J006.webp', 'Jewelry', 'Golden', 'Gold Plating', 'The design features a bold gold-tone chain connected to a sleek black circular ring, improved with a delicate pearl accent. At the center, a beautifully detailed gold starfish rests over an iridescent shell base, creating a luminous and eye-catching contrast.', 0, 0, NULL),
(8, 'Ocean Charm Necklace', 'TRN-JWL-FLR-007', 349.00, 'TNR-J007.webp', 'Jewelry', 'Golden', 'Gold Plating', 'The piece features a bold gold-tone chain connected to a sleek circular ring, accented with a delicate pearl detail. At the center hangs a finely made golden turtle charm layered over an iridescent shell base, creating a soft luminous glow with every movement.', 0, 0, NULL),
(9, 'Midnight Sapphire Bracelet', 'TRN-JWL-KDN-008', 249.00, 'TNR-J008.webp', 'Jewelry', 'Golden', 'Gold Plating', 'At the center sits a finely detailed circular charm with the classic blue evil eye motif, surrounded by radiant sunburst-style detailing and a delicate ring of shimmering stones. The polished gold chain improves its refined finish, creating a balanced and graceful look.', 0, 0, NULL),
(10, 'Regal Luxe Chain', 'TRN-JWL-CHR-009', 249.00, 'TNR-J009.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Made in a polished gold-tone finish, the sleek crescent pendant features delicate textured detailing near the top curve, adding depth without overpowering the minimal design. Suspended on a fine double-layer chain, it creates a graceful layered effect that improves its contemporary appeal.', 0, 0, NULL),
(11, 'Eternal Pearl Elegance Necklace', 'TRN-JWL-NCK-010', 249.00, 'TNR-J010.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Designed in a warm rose gold-tone finish, the pendant features delicate curved bands encrusted with fine shimmering stones, beautifully embracing a luminous pearl centerpiece. The flowing layered structure adds depth and sophistication, while the soft pearl glow improves its feminine appeal.', 0, 0, NULL),
(12, 'Celeste Enchant Hand Cuff', 'TRN-JWL-NCK-011', 399.00, 'TNR-J011.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Made in a polished gold-tone finish, the bracelet features oversized rectangular link detailing that creates a strong, contemporary look. At the center, a sleek rectangular bar decorated with fine shimmering stones adds a refined sparkle, balancing bold design with subtle glamour.', 0, 0, NULL),
(13, 'Golden Petal Glamour Earrings', 'TRN-JWL-JHM-012', 249.00, 'TNR-J012.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Made in a smooth gold-tone finish, each earring features a sleek curved silhouette that gently embraces a luminous pearl centerpiece. The open crescent design adds a contemporary edge, while the soft pearl glow brings timeless charm.', 0, 0, NULL),
(14, 'Royal Heritage Kundan Jhumkas', 'TRN-JWL-BNG-013', 249.00, 'TNR-J013.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Made in a rich gold-tone finish, the earrings feature a sculpted twisted design that creates a fluid, wave-like structure. Nestled within the curved silhouette sits a luminous pearl accent, adding softness to the bold metallic form.', 0, 0, NULL),
(15, 'Amethyst Aurora Bracelet', 'TRN-JWL-MTK-014', 249.00, 'TNR-J014.webp', 'Jewelry', 'Golden', 'Gold Plating', 'With irregular pink stone-inspired blocks set in a warm rose gold-tone frame, this piece celebrates organic texture and modern design. Each stone element has a unique cut and surface pattern, adding character and individuality to the bracelet.', 0, 0, NULL),
(16, 'Golden Bow Cuff', 'TRN-JWL-ANK-015', 449.00, 'TNR-J015.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Made in a rich dual-tone gold and rose gold finish, this bold cuff from Trinaari features layered metallic panels that converge toward a striking geometric centerpiece. The structured design creates depth, movement, and dimension, giving it a commanding presence on the wrist.', 0, 0, NULL),
(17, 'Rose Quartz Radiance Bracelet', 'TRN-JWL-PND-016', 249.00, 'TNR-J016.webp', 'Jewelry', 'Golden', 'Gold Plating', 'With raw-cut purple stone-inspired elements framed in a warm rose gold-tone setting, each segment carries its own unique texture and natural pattern. The irregular shapes and crystalline finish create depth and dimension, making every piece subtly one of a kind.', 0, 0, NULL),
(18, 'Enchanted Fairy Pendant Necklace', 'TRN-JWL-KDN-017', 549.00, 'TNR-J017.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Designed with detailed floral motifs and finely textured leaf accents, the pendant beautifully blends botanical elegance with modern styling. A subtle black center detail adds contrast, while soft pearl accents improve the feminine appeal. The circular leaf charm at the bottom completes the layered design with a graceful touch.', 0, 0, NULL),
(19, 'Voyage Chain Pendant', 'TRN-JWL-DRP-018', 249.00, 'TNR-J018.webp', 'Jewelry', 'Golden', 'Gold Plating', 'With a sleek circular frame, the pendant highlights a delicate rose gold-tone fish motif resting over a deep aqua-blue crystal base. The contrast between the warm metallic finish and the cool ocean shade creates a balanced, eye-catching look.', 0, 0, NULL),
(20, 'Twilight Majesty Necklace & Chain', 'TRN-JWL-CHR-019', 249.00, 'TNR-J019.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Made in a soft rose gold-tone finish, the pendant features a graceful fairy silhouette decorated with fine crystal embellishments. The shimmering wings reflect light with subtle iridescent hues, creating a sparkling, almost ethereal effect with every movement.', 0, 0, NULL),
(21, 'Trinaari Royal Emerald Drops', 'TRN-JWL-EAR-001', 249.00, 'TNR-J020.webp', 'Jewelry', 'Golden', 'Gold Plating', 'These stunning drop earrings from Trinaari feature a rich emerald-green centerpiece framed with delicate crystal detailing, set beautifully in a warm gold-tone finish. The deep green stone reflects light with captivating brilliance, while the surrounding micro-crystal border improves its royal appeal.', 0, 0, NULL),
(22, 'Sunray Gold Earrings', 'TRN-JWL-EAR-002', 399.00, 'TNR-J021.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Inspired by organic, fan-like forms, the sculpted detailing creates depth and dimension with every curve. The detailed ridged texture beautifully reflects light, giving the earrings a rich, rich presence without needing stones or embellishments.', 0, 0, NULL),
(23, 'Royal Edge Ring', 'TRN-JWL-RNG-003', 199.00, 'TNR-J022.webp', 'Jewelry', 'Golden', 'Gold Plating', 'This open cuff-style ring from Trinaari is designed for those who believe less is more. Made in a smooth gold-tone finish, the ring features a bold curved silhouette improved with subtle stud detailing along the base.', 0, 0, NULL),
(24, 'Amber Muse Earrings', 'TRN-JWL-EAR-004', 399.00, 'TNR-J023.webp', 'Jewelry', 'Golden', 'Gold Plating', 'With a deep wine-toned stone with natural flowing patterns, each piece carries a unique character. The irregular oval silhouette is framed in a soft gold-tone border, giving it a handmade, artistic appeal. The textured gold stud at the top adds depth and dimension, creating a balanced yet eye-catching design.', 0, 0, NULL),
(25, 'Regal Block Earrings', 'TRN-JWL-EAR-005', 399.00, 'TNR-J024.webp', 'Jewelry', 'Golden', 'Gold Plating', 'With a layered square silhouette with a high-polish gold-tone finish, the design creates depth through its stepped geometric form. The smooth reflective surface adds a rich shine, making them good for both formal and contemporary looks.', 0, 0, NULL),
(26, 'Nova Twist Earrings', 'TRN-JWL-EAR-006', 199.00, 'TNR-J025.webp', 'Jewelry', 'Golden', 'Gold Plating', 'With fluid, irregular link shapes in a smooth gold-tone finish, these earrings bring a contemporary edge to classic styling. The organic curves create a soft yet bold silhouette, making them good for women who appreciate minimal jewellery with artistic detail.', 0, 0, NULL),
(27, 'Celestial Moon Necklace', 'TRN-JWL-NCK-007', 219.00, 'TNR-J026.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'With a dual-layer chain design, the necklace showcases a minimal crescent moon charm on one layer and a sleek star pendant on the other. The fine gold-tone chains create a light, graceful look that sits beautifully around the neckline.', 0, 0, NULL),
(28, 'Heartbeat Elegance Necklace', 'TRN-JWL-NCK-008', 179.00, 'TNR-J027.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'Made in a sleek silver-tone finish, the dual-layer design features a delicate star pendant on the upper chain and a crescent moon paired with a heartbeat line charm on the lower layer. The clean metallic shine gives it a modern edge, while the symbolic elements add emotional depth.', 0, 0, NULL),
(29, 'Trinaari Silver Grace Ring Set', 'TRN-JWL-RNG-009', 179.00, 'TNR-J028.webp', 'Jewelry', 'Silver', 'Silver Plating', 'This beautifully curated ring set from Trinaari features three uniquely designed rings that can be worn individually or stacked together for a layered look.', 0, 0, NULL),
(30, 'Celestial Silver Ring Set', 'TRN-JWL-RNG-010', 249.00, 'TNR-J029.webp', 'Jewelry', 'Silver', 'Silver Plating', 'This 6-piece minimalist ring set from Trinaari is designed for effortless everyday styling. With a mix of smooth bands and subtly textured accent rings, this set allows you to stack, layer, or wear them individually depending on your mood.', 0, 0, NULL),
(31, 'Golden Celeste Ring Set', 'TRN-JWL-RNG-011', 399.00, 'TNR-J030.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'With a mix of sleek plain bands, delicate stone-accent rings, twisted textures, and layered styles, this set allows you to create endless combinations. Each ring carries a subtle detail, making the collection cohesive yet individually distinctive.', 0, 0, NULL),
(32, 'Ocean Pearl Dangle Earrings', 'TRN-JWL-EAR-012', 199.00, 'TNR-J031.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Golden scallop shell design ke beech me perfectly placed pearl detail, jo ek graceful glow deta hai. Lightweight hook style design makes them super comfortable for all-day wear.', 0, 0, NULL),
(33, 'Dual Chain Bar Pendant Necklace', 'TRN-JWL-NCK-013', 249.00, 'TNR-J032.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'This triple-layer silver necklace is designed for those who love refined minimal jewellery with a contemporary touch. With delicate chains, a sleek round charm, and a vertical bar pendant, it creates a perfectly balanced layered look without feeling heavy.', 0, 0, NULL),
(34, 'Nature’s Whisper Necklace', 'TRN-JWL-NCK-014', 199.00, 'TNR-J033.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'This silver-tone necklace features a unique dual-leaf drop design, made with detailed cutwork detailing that highlights the natural vein pattern of leaves. The symmetrical hanging leaves create a bold yet graceful silhouette.', 0, 0, NULL),
(35, 'Modern Grace Double Chain', 'TRN-JWL-CHN-015', 199.00, 'TNR-J034.webp', 'Jewelry', 'Golden', 'Gold Plating', 'This delicate layered gold necklace is designed for those who believe in subtle luxury. With fine dual chains with a sleek round charm and minimal link detailing, it creates a graceful layered effect in one perfectly balanced piece.', 0, 0, NULL),
(36, 'Nature Luxe Multi-Layer Necklace', 'TRN-JWL-NCK-016', 249.00, 'TNR-J035.webp', 'Jewelry', 'Golden', 'Gold Plating', 'This multi-layered stylish necklace from Trinaari’s Bohemian Dream Collection blends delicate chains, subtle beads, leaf charms, and minimal coin accents into one beautifully curated design.', 0, 0, NULL),
(37, 'Elegant Criss-Cross Band', 'TRN-JWL-RNG-017', 179.00, 'TNR-J036.webp', 'Jewelry', 'Golden', 'Gold Plating', 'This modern gold-tone ring features a clean circular frame intersected by a smooth horizontal band, creating a bold geometric silhouette. The open structure keeps it lightweight while the polished finish adds refined shine.', 0, 0, NULL),
(38, 'Urban Grace Coin Necklace', 'TRN-JWL-NCK-018', 199.00, 'TNR-J037.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'This layered silver necklace features two sleek chains decorated with polished round disc charms, creating a balanced and modern silhouette. The dual-disc detailing adds depth while maintaining a refined, effortless look.', 0, 0, NULL),
(39, 'Evil Eye Halo Necklace', 'TRN-JWL-NCK-019', 199.00, 'TNR-J038.webp', 'Jewelry', 'Golden', 'Gold Plating', 'This delicate gold-tone necklace features a beautifully made round evil eye pendant, designed with detailed detailing and a striking blue center. The symbolic design blends meaning with modern minimal style.', 0, 0, NULL),
(40, 'Evergreen Charm Anklet', 'TRN-JWL-ANK-020', 199.00, 'TNR-J039.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'This sleek silver anklet features a refined chain design that wraps gracefully around the ankle, adding subtle shine with every step. Lightweight and comfortable, it’s good for everyday wear or beachside styling.', 0, 0, NULL),
(41, 'Coastal Grace Anklet', 'TRN-JWL-ANK-021', 219.00, 'TNR-J040.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Inspired by the beauty of the shoreline, this delicate gold anklet features multiple tiny leaf charms that move gracefully with every step. Lightweight and refined, it adds a soft shimmer that feels natural yet eye-catching.', 0, 0, NULL),
(42, 'Infinity Link Chain Bracelet', 'TRN-JWL-BRL-022', 169.00, 'TNR-J041.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'This delicate gold-tone bracelet features a sleek infinity symbol at its center, representing eternal love, strength, and connection. The polished finish and fine chain design make it a graceful piece for everyday wear.', 0, 0, NULL),
(43, 'Love Link Heart Bracelet', 'TRN-JWL-BRL-023', 199.00, 'TNR-J042.webp', 'Jewelry', 'Golden', 'Gold Plating', 'This minimal gold-tone bracelet features a sleek heart charm at its center, symbolizing warmth, affection, and timeless connection. The fine chain design keeps it lightweight and comfortable, good for daily wear.', 0, 0, NULL),
(44, 'Geometric Grace Necklace', 'TRN-JWL-NCK-024', 199.00, 'TNR-J043.webp', 'Jewelry', 'Golden', 'Gold Plating', 'This contemporary gold-tone necklace features two sleek open square frames suspended delicately from a fine chain. The clean geometric lines create a balanced, artistic silhouette that adds subtle edge to any outfit.', 0, 0, NULL),
(45, 'Electric Spark Necklace', 'TRN-JWL-NCK-025', 229.00, 'TNR-J044.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'This silver-tone necklace features multiple lightning bolt charms delicately suspended along a fine chain, creating a dynamic and edgy silhouette. Designed to add attitude without overpowering your look.', 0, 0, NULL),
(46, 'Rosebud Elegance Bracelet', 'TRN-JWL-BRL-026', 179.00, 'TNR-J045.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'This beautiful silver-tone bracelet features a delicate rose charm with finely made leaves, symbolizing beauty, love and timeless femininity. The minimal chain keeps it light, comfortable and good for everyday wear.', 0, 0, NULL),
(47, 'Midnight Star Necklace', 'TRN-JWL-NCK-027', 199.00, 'TNR-J046.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'This beautiful silver-tone necklace features multiple delicate star charms gracefully placed along a fine chain, creating a dreamy, celestial-inspired look. Perfect balance of minimal and playful.', 0, 0, NULL),
(48, 'Liquid Drop Silver Necklace', 'TRN-JWL-NCK-028', 219.00, 'TNR-J047.webp', 'Jewelry', 'Silver', 'Silver Plating', 'This silver-tone necklace features a unique fluid-inspired pendant design that creates a bold yet beautiful stylish. The flowing structure gives it a modern, artistic appeal while keeping the overall look minimal.', 0, 0, NULL),
(49, 'Trinaari Guardian Eye Necklace', 'TRN-JWL-NCK-029', 229.00, 'TNR-J048.webp', 'Jewelry', 'Golden', 'Gold Plating', 'This beautiful gold-tone necklace features a beautifully detailed evil eye pendant, surrounded by sparkling crystal accents. Designed to blend meaning with modern fashion, it adds both charm and symbolism to your everyday look.', 0, 0, NULL),
(50, 'Everyday Statement Necklace', 'TRN-JWL-NCK-030', 229.00, 'TNR-J049.webp', 'Jewelry', 'Silver', 'Silver Plating', 'Two delicate silver-tone chains flow together, accented with polished bead details and finished with a sharp celestial star pendant at the center. The layered structure creates depth, movement and effortless edge.', 0, 0, NULL),
(51, 'Wanderlust World Bracelet', 'TRN-JWL-BRL-031', 199.00, 'TNR-J050.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'This beautiful gold-tone bracelet features a finely detailed world map charm at the center, symbolizing freedom, travel and limitless possibilities. Minimal chain design keeps it refined while the globe pendant adds meaningful character.', 0, 0, NULL),
(52, 'Trinaari Interlinked Circle Necklace', 'TRN-JWL-NCK-032', 199.00, 'TNR-J051.webp', 'Jewelry', 'Golden,Silver', 'Gold Plating, Silver Plating', 'This silver-tone necklace features delicately interlinked circular rings, symbolizing unity, strength and infinite connection. The clean geometric form keeps it modern while the layered circles add depth and movement.', 0, 0, NULL),
(53, 'Trinaari Golden Starfish Studs', 'TRN-JWL-EAR-033', 399.00, 'TNR-J052.webp', 'Jewelry', 'Golden', 'Gold Plating', 'Inspired by sunlit shores and golden sands, these starfish-shaped studs bring a bold coastal charm to your look. The smooth, sculpted curves reflect light beautifully, creating a radiant yet refined stylish.', 0, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 2),
(3, '0001_01_01_000002_create_jobs_table', 2),
(4, '2026_03_20_051617_add_address_fields_to_users_table', 3),
(5, '2026_03_20_121057_add_user_id_to_orders_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `sku_id` varchar(50) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `selling_price` decimal(10,2) DEFAULT NULL,
  `weight_kg` decimal(5,3) DEFAULT NULL,
  `size_mts` varchar(50) DEFAULT NULL,
  `colour` varchar(50) DEFAULT NULL,
  `material` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image1` varchar(255) DEFAULT NULL,
  `image2` varchar(255) DEFAULT NULL,
  `image3` varchar(255) DEFAULT NULL,
  `image4` varchar(255) DEFAULT NULL,
  `image5` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sarees_1`
--

CREATE TABLE `sarees_1` (
  `COL 1` varchar(8) DEFAULT NULL,
  `COL 2` varchar(43) DEFAULT NULL,
  `COL 3` varchar(15) DEFAULT NULL,
  `COL 4` varchar(13) DEFAULT NULL,
  `COL 5` varchar(24) DEFAULT NULL,
  `COL 6` varchar(13) DEFAULT NULL,
  `COL 7` varchar(15) DEFAULT NULL,
  `COL 8` varchar(15) DEFAULT NULL,
  `COL 9` varchar(15) DEFAULT NULL,
  `COL 10` varchar(15) DEFAULT NULL,
  `COL 11` varchar(12) DEFAULT NULL,
  `COL 12` varchar(18) DEFAULT NULL,
  `COL 13` varchar(14) DEFAULT NULL,
  `COL 14` varchar(428) DEFAULT NULL,
  `COL 15` varchar(10) DEFAULT NULL,
  `COL 16` varchar(22) DEFAULT NULL,
  `is_new` tinyint(1) DEFAULT 0,
  `is_offer` tinyint(1) DEFAULT 0,
  `offer_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `sarees_1`
--

INSERT INTO `sarees_1` (`COL 1`, `COL 2`, `COL 3`, `COL 4`, `COL 5`, `COL 6`, `COL 7`, `COL 8`, `COL 9`, `COL 10`, `COL 11`, `COL 12`, `COL 13`, `COL 14`, `COL 15`, `COL 16`, `is_new`, `is_offer`, `offer_price`) VALUES
(' ', 'Product Name', 'Sku Id', 'Selling Price', 'Packaging Weight (in kg)', 'Image 1', 'Image 2', 'Image 3', 'Image 4', 'Image 5', 'Product Type', 'Size (Mts)', 'Colour', 'Description', '', 'Material', 0, 0, NULL),
('TNR-S001', 'Phulwari Banarasi Brocade Saree', 'TRN-SAR-RED-001', '1679', '0.65', 'TNR-S001.webp', 'TNR-S001-2.webp', 'TNR-S001-3.webp', 'TNR-S001-4.webp', 'TNR-S001-5.webp', 'Saree', '5.5m + 0.8m blouse', 'PINK', 'Embrace regal elegance with the Phulwari Banarasi Brocade Saree. Crafted in vibrant fuchsia pink silk, it features intricately woven gold zari floral motifs, a wide brocade border, and a tasseled pallu. This luxurious handwoven saree exudes timeless charm, making it perfect for weddings and festive celebrations. Pair it with heirloom gold jewelry for a breathtaking bridal look.', '', 'Rich Banarasi brocade', 0, 0, NULL),
('TNR-S002', 'Mayura Emerald Banarasi Silk Saree', 'TRN-SAR-BLU-002', '2999', '0.85', 'TNR-S002.webp', 'TNR-S002-2.webp', 'TNR-S002-3.webp', 'TNR-S002-4.webp', 'TNR-S002-5.webp', 'Saree', '5.5m + 0.8m blouse', 'GREEN', 'Drape yourself in heritage luxury with the Mayura Emerald Banarasi Silk Saree. Featuring a rich emerald green body accentuated by a deep crimson border, the saree is adorned with shimmering golden zari motifs of peacocks and florals. Its regal pallu and timeless weaving artistry make it the perfect choice for weddings, receptions, and cultural celebrations. An heirloom-worthy masterpiece for every trousseau.', '', 'Handwoven Banarasi', 0, 0, NULL),
('TNR-S003', 'Rajvanshi Mocha Gold Banarasi Saree', 'TRN-SAR-WHT-003', '3499', '0.65', 'TNR-S003.webp', 'TNR-S003-2.webp', 'TNR-S003-3.webp', 'TNR-S003-4.webp', 'TNR-S003-5.webp', 'Saree', '5.5m + 0.8m blouse', 'BROWN', 'The Rajvanshi Mocha Gold Banarasi Saree celebrates understated opulence. Woven in deep mocha brown silk, it features antique gold zari vines across the body and a luxurious border with intricate paisley motifs. Its lustrous pallu completes the look, making it an elegant choice for weddings, festive evenings, and regal celebrations. A heritage piece that balances richness with subtle sophistication.', '', 'Banarasi handloom', 0, 0, NULL),
('TNR-S004', 'Gulmohar Rose Banarasi Silk Saree', 'TRN-SAR-GRN-004', '2699', '0.95', 'TNR-S004.webp', 'TNR-S004-2.webp', 'TNR-S004-3.webp', 'TNR-S004-4.webp', 'TNR-S004-5.webp', 'Saree', '5.5m + 0.8m blouse', 'PINK', 'The Gulmohar Rose Banarasi Silk Saree is a vision of grace and elegance. Its soft blush pink body is beautifully contrasted with a sea-green zari border, creating a refreshing palette for celebrations. Adorned with delicate floral motifs and a luxurious tasseled pallu, this saree radiates charm and sophistication. Perfect for engagements, day weddings, and festive occasions, it embodies Trinaari’s promise of timeless beauty.', '', 'Handwoven Banarasi', 0, 0, NULL),
('TNR-S005', 'Noor-e-Gulbanar Banarasi Silk Saree', 'TRN-SAR-PUR-005', '1599', '0.45', 'TNR-S005.webp', 'TNR-S005-2.webp', 'TNR-S005-3.webp', 'TNR-S005-4.webp', 'TNR-S005-5.webp', 'Saree', '5.5m + 0.8m blouse', 'CREAM', 'The Noor-e-Gulbanar Banarasi Saree is a vision of garden beauty woven in silk. Its cream canvas comes alive with delicate multicolour floral jaal in resham and zari, creating a timeless drape that balances subtlety with richness. Perfect for day weddings and intimate celebrations, it speaks of heritage wrapped in blossoms.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S006', 'Mayuri Emerald Bridal Banarasi Saree', 'TRN-SAR-PNK-006', '1799', '0.6', 'TNR-S006.webp', 'TNR-S006-2.webp', 'TNR-S006-3.webp', 'TNR-S006-4.webp', 'TNR-S006-5.webp', 'Saree', '5.5m + 0.8m blouse', 'GREEN', 'The Mayuri Emerald Bridal Banarasi Saree celebrates tradition with grandeur. Crafted in lush emerald silk, adorned with temple-inspired zari motifs, and finished with a regal crimson border, it embodies bridal magnificence. A masterpiece made for the mandap.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S007', 'Rangmala Rani Pink Banarasi Saree', 'TRN-SAR-BLK-007', '3999', '0.65', 'TNR-S007.webp', 'TNR-S007-2.webp', 'TNR-S007-3.webp', 'TNR-S007-4.webp', 'TNR-S007-5.webp', 'Saree', '5.5m + 0.8m blouse', 'PINK', 'Bright and celebratory, the Rangmala Rani Pink Banarasi Saree is woven with shimmering floral zari motifs across a radiant base. Its wide ornate border adds majesty, making it perfect for mehendi, sangeet, or wedding day splendour.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S008', 'Gulzar Mauve Pink Banarasi Saree', 'TRN-SAR-BGE-008', '4199', '0.65', 'TNR-S008.webp', 'TNR-S008-2.webp', 'TNR-S008-3.webp', 'TNR-S008-4.webp', 'TNR-S008-5.webp', 'Saree', '5.5m + 0.8m blouse', 'PINK', 'Feminine and graceful, the Gulzar Peach Banarasi Saree drapes you in pastel romance. Woven with fine gold zari buttas and a rich border, it’s a timeless companion for engagements and festive celebrations.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S009', 'Kanakavalli Heritage Kanjivaram Saree', 'TRN-SAR-MRN-009', '4999', '0.75', 'TNR-S009.webp', 'TNR-S009-2.webp', 'TNR-S009-3.webp', 'TNR-S009-4.webp', 'TNR-S009-5.webp', 'Saree', '5.5m + 0.8m blouse', 'GREEN', 'The Kanakavalli Heritage Kanjivaram Saree is steeped in temple artistry. Its emerald body with a crimson border and resplendent zari motifs evokes South Indian bridal regality. An heirloom drape for grand occasions.', '', 'Kanjivaram silk', 0, 0, NULL),
('TNR-S010', 'Rajlaxmi Sky Blue Banarasi Saree', 'TRN-SAR-WHT-010', '3999', '0.65', 'TNR-S010.webp', 'TNR-S010-2.webp', 'TNR-S010-3.webp', 'TNR-S010-4.webp', 'TNR-S010-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Sky Blue', 'Deep and majestic, the Rajlaxmi Violet Banarasi Saree glows with woven zari florals and peacock motifs. Its jewel-toned base and grand pallu make it an unforgettable choice for receptions and glamorous evenings.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S011', 'Sunhara Amber Banarasi Silk Saree', 'TRN-SAR-GLD-011', '4999', '0.95', 'TNR-S011.webp', 'TNR-S011-2.webp', 'TNR-S011-3.webp', 'TNR-S011-4.webp', 'TNR-S011-5.webp', 'Saree', '5.5m + 0.8m blouse', 'YELLOW', 'The Sunhara Amber Banarasi Silk Saree captures sunshine in weave — a luminous golden canvas threaded with fine zari and accented by a warm pink border. Lightweight yet opulent, it promises joyful photos and effortless grace at every daytime celebration.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S012', 'Nirvana Crimson Bridal Banarasi', 'TRN-SAR-ORG-012', '3999', '0.6', 'TNR-S012.webp', 'TNR-S012-2.webp', 'TNR-S012-3.webp', 'TNR-S012-4.webp', 'TNR-S012-5.webp', 'Saree', '5.5m + 0.8m blouse', 'RED', 'A statement in tradition, the Nirvana Crimson Bridal Banarasi is woven for the bride who desires timeless grandeur. Its deep crimson body and luxuriant gold jaal speak of centuries-old craft — a majestic heirloom for the most sacred day.', '', 'Rich Banarasi brocade', 0, 0, NULL),
('TNR-S013', 'Kashvi Cocoa Brocade Saree', 'TRN-SAR-NVY-013', '3999', '0.6', 'TNR-S013.webp', 'TNR-S013-2.webp', 'TNR-S013-3.webp', 'TNR-S013-4.webp', 'TNR-S013-5.webp', 'Saree', '5.5m + 0.8m blouse', 'SILVER', 'The Kashvi Cocoa Brocade Saree balances understated luxury with evening allure. Its warm brown base, kissed by antique-gold threads, creates a sophisticated silhouette perfect for receptions and refined festivities.', '', 'Brocade silk', 0, 0, NULL),
('TNR-S014', 'Mehak Rose Banarasi Silk Saree', 'TRN-SAR-CRM-014', '1499', '0.55', 'TNR-S014.webp', 'TNR-S014-2.webp', 'TNR-S014-3.webp', 'TNR-S014-4.webp', 'TNR-S014-5.webp', 'Saree', '5.5m + 0.8m blouse', 'PINK', 'Soft and feminine, the Mehak Rose Banarasi Silk Saree is an ode to grace. The pastel rose hue, paired with delicate zari motifs, lends an effortless romanticism that flatters every mood and moment.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S015', 'Aarohi Pastel Embroidered Net Saree', 'TRN-SAR-EMR-015', '4699', '0.7', 'TNR-S015.webp', 'TNR-S015-2.webp', 'TNR-S015-3.webp', 'TNR-S015-4.webp', 'TNR-S015-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Sage Green', 'Whisper-soft and ethereal, the Aarohi Pastel Embroidered Net Saree brings couture romance to daytime and evening celebrations. Embellished with hand-like florals and soft sparkle, it floats around you like a dream.', '', 'Embroidered net', 0, 0, NULL),
('TNR-S016', 'Samyukta Ivory Banarasi Weave Saree', 'TRN-SAR-GRY-016', '4199', '0.65', 'TNR-S016.webp', 'TNR-S016-2.webp', 'TNR-S016-3.webp', 'TNR-S016-4.webp', 'TNR-S016-5.webp', 'Saree', '5.5m + 0.8m blouse', 'GREEN', 'The Samyukta Ivory Banarasi Weave Saree is refined luxury — an understated palette elevated by antique-gold weaving. It exudes a serene poise ideal for ceremonies where elegance speaks louder than embellishment.', '', 'Banarasi silk blend', 0, 0, NULL),
('TNR-S017', 'Surabhi Coral Kanjivaram Heritage Saree', 'TRN-SAR-MRN-017', '2699', '0.95', 'TNR-S017.webp', 'TNR-S017-2.webp', 'TNR-S017-3.webp', 'TNR-S017-4.webp', 'TNR-S017-5.webp', 'Saree', '5.5m + 0.8m blouse', 'ORANGE', 'The Surabhi Coral Kanjivaram Heritage Saree channels South Indian opulence — vivid coral silk and a rich zari border that glows in every photo. It’s a timeless choice for ritual grandeur and family heirloom wardrobes.', '', 'Kanjivaram-style silk', 0, 0, NULL),
('TNR-S018', 'Zeenat Royal Sapphire Banarasi Saree', 'TRN-SAR-PCH-018', '1499', '0.55', 'TNR-S018.webp', 'TNR-S018-2.webp', 'TNR-S018-3.webp', 'TNR-S018-4.webp', 'TNR-S018-5.webp', 'Saree', '5.5m + 0.8m blouse', 'PINK', 'Elegant and dramatic, the Zeenat Royal Sapphire Banarasi Saree is woven for nights of celebration. The jewel-toned base and gilded motifs create a luminous, runway-ready silhouette.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S019', 'Roshni Multitone Celebration Saree', 'TRN-SAR-RED-019', '1599', '0.45', 'TNR-S019.webp', 'TNR-S019-2.webp', 'TNR-S019-3.webp', 'TNR-S019-4.webp', 'TNR-S019-5.webp', 'Saree', '5.5m + 0.8m blouse', 'MULTI COLOUR', 'Vibrant and joyful, the Roshni Multitone Celebration Saree is an exuberant celebration of colour and craft. Its lively palette and gleaming pallu are designed to make every festival moment memorable.', '', 'Silk blend', 0, 0, NULL),
('TNR-S020', 'Chandni Serene White Chiffon Saree', 'TRN-SAR-BLU-020', '4199', '0.65', 'TNR-S020.webp', 'TNR-S020-2.webp', 'TNR-S020-3.webp', 'TNR-S020-4.webp', 'TNR-S020-5.webp', 'Saree', '5.5m + 0.8m blouse', 'WHITE', 'The Chandni Serene White Chiffon Saree is modern elegance reimagined — a luminous white canvas embroidered with delicate silver shimmer. Perfect for brides who prefer contemporary minimalism or for glamorous evening affairs.', '', 'Chiffon/Georgette', 0, 0, NULL),
('TNR-S021', 'Neelkamal Midnight Blue Banarasi', 'TRN-SAR-WHT-021', '1679', '0.65', 'TNR-S021.webp', 'TNR-S021-2.webp', 'TNR-S021-3.webp', 'TNR-S021-4.webp', 'TNR-S021-5.webp', 'Saree', '5.5m + 0.8m blouse', 'BLUE', 'The Neelkamal Midnight Blue Banarasi Saree is woven in jewel tones with golden motifs that shimmer under evening lights. Crafted for gala nights and receptions, it balances richness with timeless elegance.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S022', 'Harini Emerald Kanjivaram Silk Saree', 'TRN-SAR-GRN-022', '2099', '0.6', 'TNR-S022.webp', 'TNR-S022-2.webp', 'TNR-S022-3.webp', 'TNR-S022-4.webp', 'TNR-S022-5.webp', 'Saree', '5.5m + 0.8m blouse', 'GREEN', 'Regal and vivid, the Harini Emerald Kanjivaram Silk Saree radiates grandeur. Its rich green body and ornate gold zari make it an heirloom piece crafted for auspicious ceremonies.', '', 'Pure Kanjivaram silk', 0, 0, NULL),
('TNR-S023', 'Rajkumari Crimson Bridal Banarasi', 'TRN-SAR-PUR-023', '1499', '0.55', 'TNR-S023.webp', 'TNR-S023-2.webp', 'TNR-S023-3.webp', 'TNR-S023-4.webp', 'TNR-S023-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Rani Pink', 'The Rajkumari Crimson Bridal Banarasi Saree epitomizes Indian bridal heritage. Woven in deep red and lavish gold, it’s a ceremonial treasure that makes every bride radiant.', '', 'Heavy Banarasi brocade', 0, 0, NULL),
('TNR-S024', 'Suhana Scarlet Banarasi Charm', 'TRN-SAR-PNK-024', '1799', '0.6', 'TNR-S024.webp', 'TNR-S024-2.webp', 'TNR-S024-3.webp', 'TNR-S024-4.webp', 'TNR-S024-5.webp', 'Saree', '5.5m + 0.8m blouse', 'RED', 'Bold yet sophisticated, the Suhana Scarlet Banarasi Charm Saree is a timeless festive favourite. Its vivid scarlet hue and antique zari detailing ensure you stand apart gracefully.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S025', 'Meera Ruby Kanjivaram Weave', 'TRN-SAR-BLK-025', '1679', '0.65', 'TNR-S025.webp', 'TNR-S025-2.webp', 'TNR-S025-3.webp', 'TNR-S025-4.webp', 'TNR-S025-5.webp', 'Saree', '5.5m + 0.8m blouse', 'RED', 'The Meera Ruby Kanjivaram Weave Saree dazzles with deep ruby hues and a luminous border. An heirloom in making, it’s the ultimate choice for a resplendent bride.', '', 'Kanjivaram silk', 0, 0, NULL),
('TNR-S026', 'Chandrika Ivory Greyish Green Banarasi', 'TRN-SAR-BGE-026', '4699', '0.7', 'TNR-S026.webp', 'TNR-S026-2.webp', 'TNR-S026-3.webp', 'TNR-S026-4.webp', 'TNR-S026-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Greyish Green', 'The Chandrika Ivory White Banarasi Saree is a statement of purity and luxury. Its serene ivory canvas, woven with luminous zari, evokes poise and sophistication.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S027', 'Shweta Pearl White Georgette Saree', 'TRN-SAR-MRN-027', '2699', '0.95', 'TNR-S027.webp', 'TNR-S027-2.webp', 'TNR-S027-3.webp', 'TNR-S027-4.webp', 'TNR-S027-5.webp', 'Saree', '5.5m + 0.8m blouse', 'WHITE', 'The Shweta Pearl White Georgette Saree is sheer sophistication. Its subtle shimmer and flowy drape redefine evening glamour for the contemporary woman.', '', 'Georgette', 0, 0, NULL),
('TNR-S028', 'Tanirika Mint Green hai Banarasi Weave', 'TRN-SAR-WHT-028', '4699', '0.7', 'TNR-S028.webp', 'TNR-S028-2.webp', 'TNR-S028-3.webp', 'TNR-S028-4.webp', 'TNR-S028-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Mint Green hai', 'Understated yet impactful, the Tanirika Grey Banarasi Weave Saree exudes modern minimalism with a touch of grandeur. Its neutral palette adds rare sophistication.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S029', 'Ahalya Cream Handwoven Saree', 'TRN-SAR-GLD-029', '3999', '0.6', 'TNR-S029.webp', 'TNR-S029-2.webp', 'TNR-S029-3.webp', 'TNR-S029-4.webp', 'TNR-S029-5.webp', 'Saree', '5.5m + 0.8m blouse', 'CREAM', 'Graceful and refreshing, the Ahalya Cream Handwoven Saree celebrates tradition in a soft pastel palette. Light yet ornate, it’s perfect for daytime festivities.', '', 'Handwoven silk-cotton', 0, 0, NULL),
('TNR-S030', 'Ragini Golden-Beige Bridal Banarasi', 'TRN-SAR-ORG-030', '4199', '0.65', 'TNR-S030.webp', 'TNR-S030-2.webp', 'TNR-S030-3.webp', 'TNR-S030-4.webp', 'TNR-S030-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Olive Green', 'The Ragini Golden-Beige Bridal Banarasi Saree glows with royal majesty. Its golden weave, ornate pallu, and regal presence make it an eternal bridal masterpiece.', '', 'Rich Banarasi brocade', 0, 0, NULL),
('TNR-S031', 'Roopvati Crimson Bridal Kanjivaram', 'TRN-SAR-NVY-031', '1799', '0.6', 'TNR-S031.webp', 'TNR-S031-2.webp', 'TNR-S031-3.webp', 'TNR-S031-4.webp', 'TNR-S031-5.webp', 'Saree', '5.5m + 0.8m blouse', 'RED', 'The Roopvati Crimson Bridal Kanjivaram Saree radiates divine bridal splendour. Its vibrant crimson silk, kissed with golden zari, is the very definition of heirloom artistry. Worn with confidence, it transforms every bride into a timeless queen.', '', 'Kanjivaram silk', 0, 0, NULL),
('TNR-S032', 'Shanaya Ebony Black Banarasi Saree', 'TRN-SAR-CRM-032', '2099', '0.6', 'TNR-S032.webp', 'TNR-S032-2.webp', 'TNR-S032-3.webp', 'TNR-S032-4.webp', 'TNR-S032-5.webp', 'Saree', '5.5m + 0.8m blouse', 'BLACK', 'The Shanaya Ebony Black Banarasi Saree is for the woman who owns the night. Its bold black canvas and golden motifs weave drama and elegance into a single masterpiece — perfect for unforgettable evenings.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S033', 'Vaidehi Charcoal Grey Silk Saree', 'TRN-SAR-EMR-033', '3499', '0.65', 'TNR-S033.webp', 'TNR-S033-2.webp', 'TNR-S033-3.webp', 'TNR-S033-4.webp', 'TNR-S033-5.webp', 'Saree', '5.5m + 0.8m blouse', 'PEACH', 'The Vaidehi Charcoal Grey Silk Saree redefines subtle grandeur. Its deep charcoal base, highlighted with muted zari, makes it an extraordinary pick for refined evenings and celebrations that demand quiet luxury.', '', 'Handwoven silk', 0, 0, NULL),
('TNR-S034', 'Ira Golden Beige Banarasi Brocade', 'TRN-SAR-GRY-034', '1799', '0.6', 'TNR-S034.webp', 'TNR-S034-2.webp', 'TNR-S034-3.webp', 'TNR-S034-4.webp', 'TNR-S034-5.webp', 'Saree', '5.5m + 0.8m blouse', 'GREEN', 'The Ira Golden Beige Banarasi Brocade Saree is a radiant blend of opulence and grace. Its shimmering beige silk and antique zari motifs create a royal aura — a must-have for every trousseau.', '', 'Banarasi brocade', 0, 0, NULL),
('TNR-S035', 'Madhavi Sapphire Blue Kanjivaram', 'TRN-SAR-MRN-035', '4699', '0.7', 'TNR-S035.webp', 'TNR-S035-2.webp', 'TNR-S035-3.webp', 'TNR-S035-4.webp', 'TNR-S035-5.webp', 'Saree', '5.5m + 0.8m blouse', 'PINK', 'The Madhavi Sapphire Blue Kanjivaram Saree is an ode to heritage grandeur. Its deep sapphire tone and exquisite golden motifs radiate regality — making it a timeless masterpiece for the modern bride.', '', 'Kanjivaram silk', 0, 0, NULL),
('TNR-S036', 'Ritika Golden Bronze Brown Mustard Banarasi', 'TRN-SAR-PCH-036', '1499', '0.55', 'TNR-S036.webp', 'TNR-S036-2.webp', 'TNR-S036-3.webp', '', 'TNR-S036-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Bronze Brown', 'The Ritika Golden Mustard Banarasi Saree radiates festive charm. Its mustard-golden silk, adorned with antique zari jaal, embodies the richness of Indian heritage and makes you glow effortlessly.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S037', 'Anaya Royal Blue Banarasi Weave', 'TRN-SAR-RED-037', '1499', '0.55', 'TNR-S037.webp', 'TNR-S037-2.webp', 'TNR-S037-3.webp', 'TNR-S037-4.webp', 'TNR-S037-5.webp', 'Saree', '5.5m + 0.8m blouse', 'BLUE', 'Bold and elegant, the Anaya Royal Blue Banarasi Saree is designed for regal evenings. Its luminous blue base and zari vines create a queenly aura perfect for unforgettable moments.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S038', 'Kalyani Peacock Blue Tissue Saree', 'TRN-SAR-BLU-038', '2099', '0.6', 'TNR-S038.webp', 'TNR-S038-2.webp', 'TNR-S038-3.webp', 'TNR-S038-4.webp', 'TNR-S038-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Peacock Blue', 'The Kalyani Silver Grey Tissue Saree redefines minimal luxury. Its metallic sheen and elegant drape make it a contemporary classic for high-fashion soirées.', '', 'Tissue silk blend', 0, 0, NULL),
('TNR-S039', 'Padmavati Crimson-Orange Kanjivaram', 'TRN-SAR-WHT-039', '4999', '0.75', 'TNR-S039.webp', 'TNR-S039-2.webp', 'TNR-S039-3.webp', 'TNR-S039-4.webp', 'TNR-S039-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Orange', 'The Padmavati Crimson-Orange Kanjivaram Saree is drenched in heritage. Its vivid hue and golden zari motifs evoke bridal splendour, celebrating South Indian grandeur at its finest.', '', 'Kanjivaram silk', 0, 0, NULL),
('TNR-S040', 'Divyanka Cream Banarasi Brocade', 'TRN-SAR-GRN-040', '3999', '0.6', 'TNR-S040.webp', 'TNR-S040-2.webp', 'TNR-S040-3.webp', 'TNR-S040-4.webp', 'TNR-S040-5.webp', 'Saree', '5.5m + 0.8m blouse', 'CREAM', 'The Divyanka Black & Gold Banarasi Brocade Saree is the epitome of bold luxury. Its jet-black base intertwined with golden jaal creates an imperial aura — perfect for nights of grandeur and power dressing.', '', 'Heavy Banarasi brocade', 0, 0, NULL),
('TNR-S041', 'Amrita Ruby Mint Green Banarasi Saree', 'TRN-SAR-PUR-041', '3999', '0.65', 'TNR-S041.webp', 'TNR-S041-2.webp', 'TNR-S041-3.webp', 'TNR-S041-4.webp', 'TNR-S041-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Mint Green', 'The Amrita Ruby Red Banarasi Saree is pure bridal opulence. Its fiery red silk and ornate golden zari motifs capture the essence of timeless Indian weddings — a regal treasure for grand occasions.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S042', 'Indira Multicolour Banarasi Charm', 'TRN-SAR-PNK-042', '1599', '0.45', 'TNR-S042.webp', 'TNR-S042-2.webp', 'TNR-S042-3.webp', 'TNR-S042-4.webp', 'TNR-S042-5.webp', 'Saree', '5.5m + 0.8m blouse', 'MULTI COLOUR', 'The Indira Emerald Green Banarasi Charm Saree shimmers with dual-tone zari artistry. Its striking green palette is designed for festivities where luxury must shine without compromise.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S043', 'Charulata Maroon Banarasi Brocade', 'TRN-SAR-BLK-043', '2099', '0.6', 'TNR-S043.webp', 'TNR-S043-2.webp', 'TNR-S043-3.webp', 'TNR-S043-4.webp', 'TNR-S043-5.webp', 'Saree', '5.5m + 0.8m blouse', 'PURPLE', 'The Charulata Maroon Banarasi Brocade Saree carries regal authority. With its deep maroon base and shimmering zari jaal, it’s a ceremonial masterpiece crafted for grand entrances.', '', 'Rich Banarasi brocade', 0, 0, NULL),
('TNR-S044', 'Devika Green-Silver Banarasi Weave', 'TRN-SAR-BGE-044', '3999', '0.6', 'TNR-S044.webp', 'TNR-S044-2.webp', 'TNR-S044-3.webp', 'TNR-S044-4.webp', 'TNR-S044-5.webp', 'Saree', '5.5m + 0.8m blouse', 'GREEN', 'The Devika Green-Silver Banarasi Weave Saree blends richness with modern shimmer. Its silver zari shines against green silk, making it perfect for weddings and luminous evenings.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S045', 'Kesarika Silver Grey Mustard Banarasi', 'TRN-SAR-MRN-045', '4999', '0.75', 'TNR-S045.webp', 'TNR-S045-2.webp', 'TNR-S045-3.webp', 'TNR-S045-4.webp', 'TNR-S045-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Silver Grey', 'The Kesarika Golden Mustard Banarasi Saree glows with festive warmth. Its rich mustard hue and ornate zari vines create a radiant aura, perfect for ceremonies where joy meets grandeur.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S046', 'Nilambari Sea-Green Banarasi', 'TRN-SAR-WHT-046', '4999', '0.75', 'TNR-S046.webp', 'TNR-S046-2.webp', 'TNR-S046-3.webp', 'TNR-S046-4.webp', 'TNR-S046-5.webp', 'Saree', '5.5m + 0.8m blouse', 'GREEN', 'The Nilambari Sea-Green Banarasi Saree embodies oceanic charm. Its shimmering sea-green silk and silver zari create a refreshing luxury designed for radiant evenings.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S047', 'Rajeshwari Crimson Banarasi Brocade', 'TRN-SAR-GLD-047', '1799', '0.6', 'TNR-S047.webp', 'TNR-S047-2.webp', 'TNR-S047-3.webp', 'TNR-S047-4.webp', 'TNR-S047-5.webp', 'Saree', '5.5m + 0.8m blouse', 'BLUE', 'The Rajeshwari Crimson Banarasi Brocade Saree is a bridal masterpiece. Its majestic red canvas, adorned with golden jaal, captures timeless bridal grandeur.', '', 'Rich Banarasi brocade', 0, 0, NULL),
('TNR-S048', 'Saanvi Pista Green Banarasi Weave', 'TRN-SAR-ORG-048', '3999', '0.65', 'TNR-S048.webp', 'TNR-S048-2.webp', 'TNR-S048-3.webp', 'TNR-S048-4.webp', 'TNR-S048-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Pista Green', 'The Saanvi Indigo Blue Banarasi Saree is woven for regal evenings. Its deep indigo tone and luminous zari weave exude imperial elegance.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S049', 'Anushka Green Banarasi Charm', 'TRN-SAR-NVY-049', '2099', '0.6', 'TNR-S049.webp', 'TNR-S049-2.webp', 'TNR-S049-3.webp', 'TNR-S049-4.webp', 'TNR-S049-5.webp', 'Saree', '5.5m + 0.8m blouse', 'GREEN', 'The Anushka Scarlet Red Banarasi Saree radiates festive spirit. Its bright scarlet silk and ornate zari motifs bring unmatched energy to every celebration.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S050', 'Pratibha Pink Green Banarasi Silk', 'TRN-SAR-CRM-050', '4999', '0.75', 'TNR-S050.webp', 'TNR-S050-2.webp', 'TNR-S050-3.webp', 'TNR-S050-4.webp', 'TNR-S050-5.webp', 'Saree', '5.5m + 0.8m blouse', 'PINK', 'The Pratibha Ivory White Banarasi Silk Saree is a symbol of serene luxury. Its ivory silk canvas adorned with golden buttas creates a graceful, timeless appeal.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S051', 'Sumedha Light Grey Banarasi', 'TRN-SAR-EMR-051', '3999', '0.65', 'TNR-S051.webp', 'TNR-S051-2.webp', 'TNR-S051-3.webp', 'TNR-S051-4.webp', 'TNR-S051-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Light Grey', 'The Sumedha Ivory Gold Banarasi Saree epitomizes timeless grace. Its ivory silk canvas adorned with antique zari jaal radiates understated luxury — a versatile treasure for both day and night celebrations.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S052', 'Kanika Ruby Red Banarasi Brocade', 'TRN-SAR-GRY-052', '1499', '0.55', 'TNR-S052.webp', 'TNR-S052-2.webp', 'TNR-S052-3.webp', 'TNR-S052-4.webp', 'TNR-S052-5.webp', 'Saree', '5.5m + 0.8m blouse', 'RED', 'The Kanika Ruby Red Banarasi Brocade Saree is crafted for grandeur. Its bold red hue and golden jaal exude bridal splendour — making every step radiant with regal charm.', '', 'Heavy Banarasi brocade', 0, 0, NULL),
('TNR-S053', 'Mrinalini Peach Brocade Banarasi', 'TRN-SAR-MRN-053', '4199', '0.65', 'TNR-S053.webp', 'TNR-S053-2.webp', 'TNR-S053-3.webp', 'TNR-S053-4.webp', 'TNR-S053-5.webp', 'Saree', '5.5m + 0.8m blouse', 'PEACH', 'The Mrinalini Golden Brocade Banarasi Saree glows with imperial majesty. Its golden silk weave and rich zari motifs are designed for unforgettable entrances at weddings and receptions.', '', 'Banarasi brocade', 0, 0, NULL),
('TNR-S054', 'Lavanya Soft Peach Banarasi', 'TRN-SAR-PCH-054', '1599', '0.45', 'TNR-S054.webp', 'TNR-S054-2.webp', 'TNR-S054-3.webp', 'TNR-S054-4.webp', 'TNR-S054-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Soft Peach', 'The Lavanya Scarlet Red Banarasi Saree radiates festive brilliance. Its vivid red body and ornate zari motifs transform every occasion into a royal celebration.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S055', 'Bhavya Red Green Banarasi Weave', 'TRN-SAR-RED-055', '2699', '0.95', 'TNR-S055.webp', 'TNR-S055-2.webp', 'TNR-S055-3.webp', 'TNR-S055-4.webp', 'TNR-S055-5.webp', 'Saree', '5.5m + 0.8m blouse', 'Red Green', 'The Bhavya Green Gold Banarasi Saree embodies cultural richness. Its lively green silk and temple-inspired zari work are crafted to celebrate auspicious rituals with grandeur.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S056', 'Sarojini Golden Yellow Banarasi', 'TRN-SAR-BLU-056', '4999', '0.95', 'TNR-S056.webp', 'TNR-S056-2.webp', 'TNR-S056-3.webp', 'TNR-S056-4.webp', 'TNR-S056-5.webp', 'Saree', '5.5m + 0.8m blouse', 'YELLOW', 'The Sarojini Golden Yellow Banarasi Saree radiates sunshine. Its marigold hue and ornate zari vines make it the perfect pick for haldi ceremonies and joyous daytime festivities.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S057', 'Anuradha Blue-Pink Banarasi Charm', 'TRN-SAR-WHT-057', '2699', '0.95', 'TNR-S057.webp', 'TNR-S057-2.webp', 'TNR-S057-3.webp', 'TNR-S057-4.webp', 'TNR-S057-5.webp', 'Saree', '5.5m + 0.8m blouse', 'BLUE', 'The Anuradha Blue-Pink Banarasi Saree celebrates colour play. Its royal blue silk paired with a radiant pink border creates a striking contrast designed for festive grandeur.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S058', 'Kamini Blue-Golden Banarasi Weave', 'TRN-SAR-GRN-058', '2999', '0.85', 'TNR-S058.webp', 'TNR-S058-2.webp', 'TNR-S058-3.webp', 'TNR-S058-4.webp', 'TNR-S058-5.webp', 'Saree', '5.5m + 0.8m blouse', 'BLUE', 'The Kamini Blue-Golden Banarasi Saree blends bold hues with luminous zari. Its royal drape transforms evening celebrations into occasions of imperial splendour.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S059', 'Prerana Emerald Green Banarasi', 'TRN-SAR-PUR-059', '2999', '0.85', 'TNR-S059.webp', 'TNR-S059-2.webp', 'TNR-S059-3.webp', 'TNR-S059-4.webp', 'TNR-S059-5.webp', 'Saree', '5.5m + 0.8m blouse', 'GREEN', 'The Prerana Emerald Green Banarasi Saree embodies cultural opulence. Its emerald silk, adorned with rich zari, captures timeless festive luxury.', '', 'Banarasi silk', 0, 0, NULL),
('TNR-S060', 'Chitrangada Light Green Banarasi Silk', 'TRN-SAR-PNK-060', '4699', '0.7', 'TNR-S060.webp', 'TNR-S060-2.webp', 'TNR-S060-3.webp', 'TNR-S060-4.webp', 'TNR-S060-5.webp', 'Saree', '5.5m + 0.8m blouse', 'LIGHT GREEN', 'The Chitrangada Light Green Banarasi Saree exudes refreshing elegance. Its pastel tone paired with golden weaving makes it a graceful pick for daytime festivities and elegant soirées.', '', 'Banarasi silk', 0, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('d3iW3mWyeMPL1kmrDD3S6yRXNSRUnVR1VjVtRqqB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoib3dqa0J5MTk5anZ4QnJXSk55a2QyejZxTVJ3VnIzYWo1cVBseXl2NyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9qZXdlbGxlcnkiO3M6NToicm91dGUiO3M6MTU6Impld2VsbGVyeS5pbmRleCI7fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO31zOjE1OiJhZG1pbl9sb2dnZWRfaW4iO2I6MTt9', 1773920888);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `phone` varchar(20) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `landmark` varchar(255) NOT NULL,
  `address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `phone`, `pincode`, `landmark`, `address`) VALUES
(1, 'Nupur Verma', 'nupurv66@gmail.com', '$2y$12$dFC6bG6dFjGpBaCDxeRA2OZpsyzFN7g/50qKvxw5oSRW1WNki02C.', '2026-03-18 12:05:07', '6200899986', '828125', 'Bus Stand', 'Dhanbad, Jharkhand');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jewellery`
--
ALTER TABLE `jewellery`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `SKU_ID` (`SKU_ID`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jewellery`
--
ALTER TABLE `jewellery`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
