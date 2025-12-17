<?php
/**
 * Generate Dummy Data for Posts and Pages
 * 
 * Akses file ini via: yoursite.com/wp-content/themes/starterkit/generate-dummy-data.php
 * 
 * PENTING: File ini harus dihapus atau diamankan di lingkungan production.
 * 
 * @package StarterKit
 */

// Load WordPress
require_once( dirname( dirname( dirname( dirname( __FILE__ ) ) ) ) . '/wp-load.php' );

// Security check - only allow logged-in administrators
if ( ! is_user_logged_in() || ! current_user_can( 'administrator' ) ) {
	wp_die( 'Anda harus login sebagai administrator untuk mengakses halaman ini.' );
}

// Handle form submission
$action = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : '';
$num_posts = isset( $_GET['posts'] ) ? intval( $_GET['posts'] ) : 5;
$num_pages = isset( $_GET['pages'] ) ? intval( $_GET['pages'] ) : 3;

$results = array();

if ( $action === 'generate' ) {
	// Generate dummy posts
	if ( $num_posts > 0 ) {
		$post_titles = array(
			'Panduan Lengkap Belajar HTML5 untuk Pemula',
			'CSS Modern: Flexbox dan Grid Layout',
			'JavaScript ES6+: Fitur-Fitur Terbaru yang Wajib Dikuasai',
			'React.js untuk Frontend Developer: Konsep Dasar dan Praktik',
			'Vue.js vs React: Mana yang Lebih Baik untuk Proyek Anda?',
			'TypeScript untuk Frontend: Mengapa Harus Menggunakan TypeScript?',
			'Responsive Design dengan CSS: Mobile-First Approach',
			'Web Performance Optimization: Teknik Meningkatkan Kecepatan Website',
			'Tailwind CSS: Framework Utility-First untuk Development Cepat',
			'State Management di Frontend: Redux, Zustand, dan Context API',
			'API Integration dengan Fetch dan Axios',
			'Build Tools Modern: Webpack, Vite, dan Parcel',
			'PWA (Progressive Web App): Membuat Website Seperti Aplikasi Mobile',
			'Testing Frontend: Unit Testing dengan Jest dan React Testing Library',
			'Accessibility (A11y): Membuat Website yang Ramah untuk Semua Pengguna',
		);

		$post_content_samples = array(
			'<p>Frontend development adalah salah satu bidang yang paling dinamis dalam dunia web development. Sebagai frontend developer, Anda bertanggung jawab untuk membuat antarmuka pengguna yang menarik, responsif, dan mudah digunakan.</p><p>Dalam artikel ini, kita akan membahas berbagai konsep penting yang harus dikuasai oleh setiap frontend developer, mulai dari HTML5, CSS3, hingga JavaScript modern dan framework populer seperti React dan Vue.js.</p><h2>Konsep Dasar Frontend Development</h2><ul><li><strong>HTML5:</strong> Struktur dasar dari setiap halaman web. HTML5 memperkenalkan elemen semantik baru yang membuat kode lebih mudah dibaca dan dirawat.</li><li><strong>CSS3:</strong> Styling dan layout modern dengan fitur seperti Flexbox, Grid, dan animasi CSS yang powerful.</li><li><strong>JavaScript ES6+:</strong> Bahasa pemrograman yang membuat website menjadi interaktif dengan fitur modern seperti arrow functions, destructuring, dan async/await.</li></ul><p>Dengan menguasai ketiga teknologi dasar ini, Anda sudah memiliki fondasi yang kuat untuk menjadi frontend developer yang handal. Selanjutnya, Anda bisa mempelajari framework dan library modern untuk meningkatkan produktivitas development.</p>',
			'<p>Responsive design adalah kunci utama dalam frontend development modern. Dengan semakin banyaknya perangkat dengan berbagai ukuran layar, penting untuk memastikan website Anda terlihat sempurna di semua device.</p><p>Mobile-first approach adalah strategi yang sangat direkomendasikan. Alih-alih membuat design untuk desktop terlebih dahulu, mulailah dengan design untuk mobile, kemudian tingkatkan untuk layar yang lebih besar.</p><h2>Teknik Responsive Design</h2><ol><li><strong>Media Queries:</strong> Gunakan CSS media queries untuk menyesuaikan layout berdasarkan ukuran layar. Mulai dengan breakpoint untuk mobile (320px), tablet (768px), dan desktop (1024px).</li><li><strong>Flexbox dan Grid:</strong> CSS Grid dan Flexbox memudahkan pembuatan layout yang responsif tanpa perlu banyak media queries. Grid sangat cocok untuk layout dua dimensi, sementara Flexbox ideal untuk layout satu dimensi.</li><li><strong>Unit Relatif:</strong> Gunakan unit relatif seperti rem, em, dan persentase daripada pixel tetap. Ini memastikan elemen dapat menyesuaikan dengan ukuran font dan layar pengguna.</li></ol><p>Dengan menerapkan teknik-teknik ini, website Anda akan memberikan pengalaman yang konsisten dan menyenangkan di semua perangkat.</p>',
			'<p>JavaScript modern telah berkembang pesat dengan diperkenalkannya ES6 (ECMAScript 2015) dan versi-versi selanjutnya. Fitur-fitur baru ini membuat kode JavaScript lebih mudah dibaca, ditulis, dan dirawat.</p><p>Arrow functions, template literals, destructuring, dan spread operator adalah beberapa fitur yang wajib dikuasai oleh setiap frontend developer modern. Fitur-fitur ini tidak hanya membuat kode lebih ringkas, tetapi juga lebih powerful.</p><h2>Best Practices JavaScript Modern</h2><p>Selalu gunakan const dan let daripada var untuk deklarasi variabel. Const digunakan untuk nilai yang tidak akan diubah, sementara let digunakan untuk nilai yang bisa berubah. Ini membantu mencegah bug yang sering terjadi dengan hoisting dan scope issues pada var.</p><blockquote><p>"Kode yang baik bukan hanya kode yang berfungsi, tetapi kode yang mudah dibaca dan dipahami oleh developer lain, termasuk diri Anda di masa depan."</p></blockquote><p>Async/await adalah cara modern untuk menangani asynchronous operations. Ini membuat kode asynchronous terlihat seperti synchronous code, sehingga lebih mudah dipahami dan di-debug dibandingkan dengan callback atau Promise chains yang kompleks.</p>',
			'<p>Framework JavaScript modern seperti React, Vue.js, dan Angular telah mengubah cara kita membangun aplikasi web. Framework-framework ini memungkinkan kita untuk membuat aplikasi yang lebih kompleks dengan kode yang lebih terorganisir dan mudah dirawat.</p><p>React, yang dikembangkan oleh Facebook, menggunakan konsep component-based architecture. Setiap bagian dari UI adalah komponen yang dapat digunakan kembali, membuat kode lebih modular dan efisien.</p><h2>Keuntungan Menggunakan Framework</h2><ul><li><strong>Reusability:</strong> Komponen dapat digunakan kembali di berbagai bagian aplikasi, mengurangi duplikasi kode.</li><li><strong>State Management:</strong> Framework modern menyediakan cara yang lebih baik untuk mengelola state aplikasi, membuat data flow lebih predictable.</li><li><strong>Ecosystem:</strong> Framework populer memiliki ekosistem yang kaya dengan library dan tools yang mendukung development.</li><li><strong>Performance:</strong> Virtual DOM dan optimasi lainnya membuat aplikasi lebih cepat dan efisien.</li></ul><p>Namun, penting untuk diingat bahwa framework adalah tools, bukan tujuan. Pahami dasar-dasar JavaScript terlebih dahulu sebelum terjun ke framework, karena pemahaman yang kuat tentang JavaScript akan membuat Anda lebih efektif dalam menggunakan framework apapun.</p>',
			'<p>Web performance optimization adalah aspek kritis dalam frontend development. Website yang lambat akan membuat pengguna frustrasi dan meningkatkan bounce rate. Ada banyak teknik yang dapat digunakan untuk meningkatkan performa website.</p><p>Lazy loading images, code splitting, minification, dan caching adalah beberapa teknik yang paling efektif. Selain itu, optimasi bundle size dengan tree shaking dan menggunakan CDN untuk static assets juga sangat membantu.</p><h2>Teknik Optimasi Performance</h2><p>Gunakan tools seperti Lighthouse, WebPageTest, dan Chrome DevTools untuk mengidentifikasi bottleneck performance. Metrics seperti First Contentful Paint (FCP), Largest Contentful Paint (LCP), dan Time to Interactive (TTI) adalah indikator penting yang harus diperhatikan.</p><p>Code splitting memungkinkan Anda untuk memecah bundle JavaScript menjadi chunks yang lebih kecil, sehingga browser hanya perlu memuat kode yang diperlukan untuk halaman tertentu. Ini secara signifikan mengurangi initial load time.</p>',
		);

		$categories = array( 'Tidak Dikategorikan', 'Tutorial', 'Tips & Trik', 'Framework', 'JavaScript', 'CSS', 'HTML' );
		
		// Ensure categories exist and store their IDs
		$category_ids = array();
		foreach ( $categories as $cat_name ) {
			$term = term_exists( $cat_name, 'category' );
			if ( $term ) {
				$category_ids[] = (int) $term['term_id'];
			} else {
				$term = wp_insert_term( $cat_name, 'category' );
				if ( ! is_wp_error( $term ) ) {
					$category_ids[] = (int) $term['term_id'];
				}
			}
		}

		$created_posts = 0;
		for ( $i = 0; $i < $num_posts; $i++ ) {
			$title = $post_titles[ array_rand( $post_titles ) ];
			$content = $post_content_samples[ array_rand( $post_content_samples ) ];
			
			// Add some variation to content
			$content .= '<p>Artikel ini adalah bagian dari seri tutorial frontend development yang dirancang untuk membantu developer meningkatkan skill mereka dalam membangun website modern dan interaktif.</p>';

			// Get a random category ID
			$random_category_id = ! empty( $category_ids ) ? $category_ids[ array_rand( $category_ids ) ] : 1;

			$post_data = array(
				'post_title'    => $title . ' ' . ( $i > 0 ? '(' . ( $i + 1 ) . ')' : '' ),
				'post_content'  => $content,
				'post_status'   => 'publish',
				'post_type'     => 'post',
				'post_author'   => get_current_user_id(),
				'post_date'     => date( 'Y-m-d H:i:s', strtotime( '-' . ( $i * 2 ) . ' days' ) ),
				'post_category' => array( $random_category_id ),
			);

			$post_id = wp_insert_post( $post_data );
			
			if ( ! is_wp_error( $post_id ) ) {
				$created_posts++;
			}
		}

		$results['posts'] = $created_posts;
	}

	// Generate dummy pages
	if ( $num_pages > 0 ) {
		$page_titles = array(
			'Tentang Kami',
			'Layanan Kami',
			'Kontak',
			'Kebijakan Privasi',
			'Syarat & Ketentuan',
			'FAQ',
			'Portfolio',
			'Blog',
			'Tim',
			'Testimoni',
		);

		$page_content_samples = array(
			'<h2>Selamat Datang di Halaman Kami</h2><p>Kami adalah tim frontend developer yang berdedikasi untuk menciptakan pengalaman web yang luar biasa. Dengan keahlian dalam HTML, CSS, JavaScript, dan berbagai framework modern, kami membantu klien membangun website yang tidak hanya indah, tetapi juga fungsional dan performa tinggi.</p><p>Tim kami terdiri dari developer berpengalaman yang terus mengikuti perkembangan teknologi terbaru dalam dunia frontend development. Kami percaya bahwa website yang baik adalah kombinasi antara design yang menarik, user experience yang mulus, dan performa yang optimal.</p><h3>Visi Kami</h3><p>Menjadi partner terpercaya dalam pengembangan frontend yang memberikan solusi inovatif dan berkualitas tinggi untuk setiap proyek web development.</p>',
			'<h2>Layanan Frontend Development</h2><p>Kami menyediakan berbagai layanan untuk membantu Anda membangun website yang modern dan responsif. Setiap proyek dikerjakan dengan standar kualitas tinggi dan mengikuti best practices terbaru dalam industri.</p><ul><li><strong>Website Development:</strong> Pembuatan website responsif dengan HTML5, CSS3, dan JavaScript modern</li><li><strong>Framework Integration:</strong> Implementasi React, Vue.js, atau Angular sesuai kebutuhan proyek</li><li><strong>UI/UX Implementation:</strong> Transformasi design menjadi kode yang fungsional dan menarik</li><li><strong>Performance Optimization:</strong> Optimasi kecepatan dan performa website untuk pengalaman pengguna yang lebih baik</li></ul><p>Kami bekerja dengan berbagai teknologi modern seperti React, Vue.js, TypeScript, Tailwind CSS, dan banyak lagi untuk memastikan website Anda menggunakan teknologi terdepan.</p>',
			'<h2>Konten Halaman</h2><p>Halaman ini menampilkan berbagai informasi penting tentang layanan dan keahlian kami dalam bidang frontend development. Kami berkomitmen untuk memberikan solusi terbaik bagi setiap klien.</p><blockquote><p>"Kualitas kode yang baik adalah investasi jangka panjang. Website yang dibangun dengan standar tinggi akan lebih mudah dirawat dan dikembangkan di masa depan."</p></blockquote><p>Dengan pengalaman bertahun-tahun dalam industri web development, kami memahami bahwa setiap proyek memiliki kebutuhan yang unik. Oleh karena itu, kami selalu berusaha memberikan solusi yang disesuaikan dengan kebutuhan spesifik setiap klien.</p>',
		);

		$created_pages = 0;
		for ( $i = 0; $i < $num_pages; $i++ ) {
			$title = $page_titles[ array_rand( $page_titles ) ];
			$content = $page_content_samples[ array_rand( $page_content_samples ) ];
			
			// Add variation
			$content .= '<p>Halaman ini dibuat untuk memberikan informasi lengkap tentang layanan dan keahlian kami dalam bidang frontend web development.</p>';

			$page_data = array(
				'post_title'   => $title . ( $i > 0 ? ' ' . ( $i + 1 ) : '' ),
				'post_content' => $content,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_author'  => get_current_user_id(),
				'post_date'    => date( 'Y-m-d H:i:s', strtotime( '-' . $i . ' days' ) ),
			);

			$page_id = wp_insert_post( $page_data );
			
			if ( ! is_wp_error( $page_id ) ) {
				$created_pages++;
			}
		}

		$results['pages'] = $created_pages;
	}
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Generate Data Artikel - StarterKit Theme</title>
	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}
		body {
			font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
			line-height: 1.6;
			color: #333;
			background: #f5f5f5;
			padding: 40px 20px;
		}
		.container {
			max-width: 800px;
			margin: 0 auto;
			background: white;
			padding: 40px;
			border-radius: 8px;
			box-shadow: 0 2px 10px rgba(0,0,0,0.1);
		}
		h1 {
			color: #2c3e50;
			margin-bottom: 10px;
			font-size: 28px;
		}
		.subtitle {
			color: #7f8c8d;
			margin-bottom: 30px;
			font-size: 14px;
		}
		.warning {
			background: #fff3cd;
			border-left: 4px solid #ffc107;
			padding: 15px;
			margin-bottom: 30px;
			border-radius: 4px;
		}
		.warning strong {
			color: #856404;
		}
		.form-group {
			margin-bottom: 20px;
		}
		label {
			display: block;
			margin-bottom: 8px;
			font-weight: 600;
			color: #2c3e50;
		}
		input[type="number"] {
			width: 100%;
			padding: 10px;
			border: 1px solid #ddd;
			border-radius: 4px;
			font-size: 16px;
		}
		.btn {
			background: #3498db;
			color: white;
			padding: 12px 30px;
			border: none;
			border-radius: 4px;
			font-size: 16px;
			cursor: pointer;
			text-decoration: none;
			display: inline-block;
			transition: background 0.3s;
		}
		.btn:hover {
			background: #2980b9;
		}
		.btn-danger {
			background: #e74c3c;
		}
		.btn-danger:hover {
			background: #c0392b;
		}
		.success {
			background: #d4edda;
			border-left: 4px solid #28a745;
			padding: 15px;
			margin-bottom: 20px;
			border-radius: 4px;
		}
		.success strong {
			color: #155724;
		}
		.links {
			margin-top: 30px;
			padding-top: 20px;
			border-top: 1px solid #eee;
		}
		.links a {
			color: #3498db;
			text-decoration: none;
			margin-right: 15px;
		}
		.links a:hover {
			text-decoration: underline;
		}
	</style>
</head>
<body>
	<div class="container">
		<h1>Generate Data Artikel</h1>
		<p class="subtitle">StarterKit Theme - Alat Development</p>

		<div class="warning">
			<strong>⚠️ Peringatan Keamanan:</strong> File ini harus dihapus atau diamankan di lingkungan production. File ini hanya ditujukan untuk keperluan development dan testing.
		</div>

		<?php if ( ! empty( $results ) ) : ?>
			<div class="success">
				<strong>✓ Berhasil!</strong><br>
				<?php if ( isset( $results['posts'] ) ) : ?>
					Berhasil membuat <?php echo esc_html( $results['posts'] ); ?> artikel.<br>
				<?php endif; ?>
				<?php if ( isset( $results['pages'] ) ) : ?>
					Berhasil membuat <?php echo esc_html( $results['pages'] ); ?> halaman.
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<form method="get" action="">
			<input type="hidden" name="action" value="generate">
			
			<div class="form-group">
				<label for="posts">Jumlah Artikel yang Akan Dibuat:</label>
				<input type="number" id="posts" name="posts" value="<?php echo esc_attr( $num_posts ); ?>" min="0" max="50">
			</div>

			<div class="form-group">
				<label for="pages">Jumlah Halaman yang Akan Dibuat:</label>
				<input type="number" id="pages" name="pages" value="<?php echo esc_attr( $num_pages ); ?>" min="0" max="20">
			</div>

			<button type="submit" class="btn">Generate Data Artikel</button>
		</form>

		<div class="links">
			<a href="<?php echo esc_url( home_url() ); ?>">← Kembali ke Beranda</a>
			<a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>">Lihat Artikel</a>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>">Lihat Halaman</a>
		</div>
	</div>
</body>
</html>

