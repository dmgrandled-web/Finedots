<?php
// Compute path prefix based on file existence to ensure proper linking regardless of page location or hosting directory
$path_prefix = '';
if (file_exists('index.php')) {
    $path_prefix = '';
} elseif (file_exists('../index.php')) {
    $path_prefix = '../';
} elseif (file_exists('../../index.php')) {
    $path_prefix = '../../';
}

// Active page detection
$current_page = basename($_SERVER['SCRIPT_NAME']);
$current_dir = basename(dirname($_SERVER['SCRIPT_NAME']));

function isActive($pageName, $dirName = null) {
    global $current_page, $current_dir;
    if ($dirName !== null) {
        return ($current_dir === $dirName || $current_page === $pageName);
    }
    return $current_page === $pageName;
}

function getNavLinkClasses($pageName, $dirName = null) {
    if (isActive($pageName, $dirName)) {
        return "font-bold text-[11px] xl:text-[12px] tracking-widest uppercase transition-colors relative group flex flex-col items-center text-brand-red";
    } else {
        return "font-bold text-[11px] xl:text-[12px] tracking-widest uppercase transition-colors relative group text-brand-dark hover:text-brand-red";
    }
}

function getNavIndicator($pageName, $dirName = null) {
    if (isActive($pageName, $dirName)) {
        return '<span class="absolute -bottom-2 w-1.5 h-1.5 rounded-full bg-brand-red scale-100"></span>';
    } else {
        return '<span class="absolute -bottom-1 left-0 h-[2px] bg-brand-red transition-all duration-300 w-0 group-hover:w-full"></span>';
    }
}

function getDropdownItemClasses($pageName) {
    if (isActive($pageName)) {
        return "nav-dropdown-item text-brand-red";
    }
    return "nav-dropdown-item";
}

function getMobileNavLinkClasses($pageName, $dirName = null) {
    if (isActive($pageName, $dirName)) {
        return "mobile-link text-2xl font-black transition-colors w-full border-b border-brand-light/20 pb-3 text-brand-red";
    } else {
        return "mobile-link text-2xl font-black transition-colors w-full border-b border-brand-light/20 pb-3 text-brand-dark hover:text-brand-red";
    }
}

function getMobileDropdownItemClasses($pageName) {
    if (isActive($pageName)) {
        return "mobile-link text-base font-bold text-brand-red";
    }
    return "mobile-link text-base font-bold text-brand-slate hover:text-brand-red";
}

$action_btn_text = "Contact Us";
if ($current_page === 'products.php' || $current_dir === 'products' || $current_page === 'solutions.php' || $current_dir === 'solutions' || $current_page === 'downloads.php') {
    $action_btn_text = "Get Quote";
}
?>

<style>
    /* Navigation Glassmorphism */
    .nav-glass {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }
    
    /* Dropdowns */
    .nav-dropdown-group { position: relative; }
    .nav-dropdown-menu {
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%) translateY(10px);
        background: #ffffff !important;
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 1rem;
        padding: 0.5rem;
        min-width: 200px;
        box-shadow: 0 10px 40px -10px rgba(0,0,0,0.1);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 100;
    }
    .nav-dropdown-group:hover .nav-dropdown-menu { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }
    .nav-dropdown-item {
        display: block;
        padding: 0.75rem 1rem;
        color: #111111 !important;
        font-size: 12px;
        font-weight: 700;
        border-radius: 0.5rem;
        transition: all 0.2s;
    }
    .nav-dropdown-item:hover { background: #fafafa !important; color: #be0509 !important; }
</style>

    <!-- ================= FLOATING NAVIGATION ================= -->
    <header class="fixed w-full top-0 z-[60] transition-all duration-500 pt-4 px-4" id="header">
    <nav class="max-w-7xl mx-auto nav-glass rounded-full px-5 py-3 shadow-glass transition-all duration-500 flex justify-between items-center" id="navbar">
            
            <a href="<?php echo $path_prefix; ?>index.php" class="flex items-center gap-2 z-50 group shrink-0 hover:opacity-80 transition-opacity">
                <img src="<?php echo $path_prefix; ?>assets/images/Logos/FineDots Logo.png" alt="FineDots Logo" class="h-6 w-auto object-contain group-hover:scale-105 transition-transform duration-300" onerror="this.style.display='none'">
                <span class="text-xl md:text-2xl font-black tracking-tight text-brand-dark leading-none pt-0.5 transition-colors" id="nav-brand-text">FineDots</span>
            </a>

            <!-- Desktop Links with Dropdowns -->
            <div class="hidden lg:flex items-center space-x-5 xl:space-x-7 flex-grow justify-center">
                <a href="<?php echo $path_prefix; ?>index.php" class="<?php echo getNavLinkClasses('index.php'); ?>">
                    Home
                    <?php echo getNavIndicator('index.php'); ?>
                </a>
                <a href="<?php echo $path_prefix; ?>about.php" class="<?php echo getNavLinkClasses('about.php'); ?>">
                    About
                    <?php echo getNavIndicator('about.php'); ?>
                </a>
                
                <!-- Products Dropdown -->
                <div class="nav-dropdown-group pb-4 -mb-4">
                    <a href="<?php echo $path_prefix; ?>products.php" class="<?php echo getNavLinkClasses('products.php', 'products'); ?> flex items-center gap-1">
                        Products <i class="ph-bold ph-caret-down"></i>
                        <?php echo getNavIndicator('products.php', 'products'); ?>
                    </a>
                    <div class="nav-dropdown-menu">
                        <a href="<?php echo $path_prefix; ?>products/3d-video-walls.php" class="<?php echo getDropdownItemClasses('3d-video-walls.php'); ?>">3D Video Walls</a>
                        <a href="<?php echo $path_prefix; ?>products/indoor-video-walls.php" class="<?php echo getDropdownItemClasses('indoor-video-walls.php'); ?>">Indoor Video Walls</a>
                        <a href="<?php echo $path_prefix; ?>products/industrial-displays.php" class="<?php echo getDropdownItemClasses('industrial-displays.php'); ?>">Industrial Displays</a>
                        <a href="<?php echo $path_prefix; ?>products/outdoor-video-walls.php" class="<?php echo getDropdownItemClasses('outdoor-video-walls.php'); ?>">Outdoor Video Walls</a>
                        <a href="<?php echo $path_prefix; ?>products/creative-displays.php" class="<?php echo getDropdownItemClasses('creative-displays.php'); ?>">Creative Displays</a>
                        <a href="<?php echo $path_prefix; ?>products/vehicle-advertising-displays.php" class="<?php echo getDropdownItemClasses('vehicle-advertising-displays.php'); ?>">Vehicle Advertising Displays</a>
                        <div class="border-t border-brand-light/20 my-1"></div>
                        <a href="<?php echo $path_prefix; ?>products.php" class="nav-dropdown-item text-brand-red flex items-center gap-1">View All Products <i class="ph-bold ph-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Solutions Dropdown -->
                <div class="nav-dropdown-group pb-4 -mb-4">
                    <a href="<?php echo $path_prefix; ?>solutions.php" class="<?php echo getNavLinkClasses('solutions.php', 'solutions'); ?> flex items-center gap-1">
                        Solutions <i class="ph-bold ph-caret-down"></i>
                        <?php echo getNavIndicator('solutions.php', 'solutions'); ?>
                    </a>
                    <div class="nav-dropdown-menu">
                        <a href="<?php echo $path_prefix; ?>solutions/advertising-solutions.php" class="<?php echo getDropdownItemClasses('advertising-solutions.php'); ?>">Advertising</a>
                        <a href="<?php echo $path_prefix; ?>solutions/bus-solutions.php" class="<?php echo getDropdownItemClasses('bus-solutions.php'); ?>">Bus Solutions</a>
                        <a href="<?php echo $path_prefix; ?>solutions/educational-institution.php" class="<?php echo getDropdownItemClasses('educational-institution.php'); ?>">Educational Institutions</a>
                        <a href="<?php echo $path_prefix; ?>solutions/hospitals-video-walls.php" class="<?php echo getDropdownItemClasses('hospitals-video-walls.php'); ?>">Hospitals Video Walls</a>
                        <a href="<?php echo $path_prefix; ?>solutions/highways-traffic.php" class="<?php echo getDropdownItemClasses('highways-traffic.php'); ?>">Highways & Traffic Solutions</a>
                        <a href="<?php echo $path_prefix; ?>solutions/retail-solutions.php" class="<?php echo getDropdownItemClasses('retail-solutions.php'); ?>">Retail</a>
                        <a href="<?php echo $path_prefix; ?>solutions/restaurants-pubs.php" class="<?php echo getDropdownItemClasses('restaurants-pubs.php'); ?>">Restaurants & Pubs</a>
                        <a href="<?php echo $path_prefix; ?>solutions/media-entertainment.php" class="<?php echo getDropdownItemClasses('media-entertainment.php'); ?>">Media & Entertainment</a>
                        <a href="<?php echo $path_prefix; ?>solutions/worship-solutions.php" class="<?php echo getDropdownItemClasses('worship-solutions.php'); ?>">Worship</a>
                        <div class="border-t border-brand-light/20 my-1"></div>
                        <a href="<?php echo $path_prefix; ?>solutions.php" class="nav-dropdown-item text-brand-red flex items-center gap-1">View All Solutions <i class="ph-bold ph-arrow-right"></i></a>
                    </div>
                </div>


                <a href="<?php echo $path_prefix; ?>blogs.php" class="<?php echo getNavLinkClasses('blogs.php', 'blogs'); ?>">
                    Blogs
                    <?php echo getNavIndicator('blogs.php', 'blogs'); ?>
                </a>
                <a href="<?php echo $path_prefix; ?>downloads.php" class="<?php echo getNavLinkClasses('downloads.php'); ?>">
                    Downloads
                    <?php echo getNavIndicator('downloads.php'); ?>
                </a>
            </div>

            <div class="hidden lg:flex items-center space-x-4 shrink-0">
                <a href="<?php echo $path_prefix; ?>join.php" class="text-brand-dark font-bold text-[11px] tracking-widest uppercase hover:text-brand-red transition-colors">Join Us</a>
                <a href="<?php echo $path_prefix; ?>signin.php" class="text-brand-dark font-bold text-[11px] tracking-widest uppercase hover:text-brand-red transition-colors">Sign In</a>
                <a href="https://cpq.finedots.in" class="text-brand-dark font-bold text-[11px] tracking-widest uppercase hover:text-brand-red transition-colors">Price</a>
                <a href="<?php echo $path_prefix; ?>contact.php" class="bg-brand-dark text-white px-5 py-2.5 rounded-full font-bold text-[11px] tracking-widest uppercase transition-all duration-300 hover:bg-brand-red hover:shadow-glow border border-brand-dark hover:border-brand-red">
                    <?php echo $action_btn_text; ?>
                </a>
            </div>

            <button id="mobile-menu-btn" class="lg:hidden w-10 h-10 rounded-full bg-white flex items-center justify-center text-brand-dark hover:text-brand-red transition-colors z-50 shadow-sm border border-brand-light/30">
                <i class="ph ph-list text-xl" id="menu-icon"></i>
            </button>
        </nav>
    </header>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="fixed inset-0 bg-gradient-to-br from-white/80 via-white/95 to-white/70 backdrop-blur-xl shadow-[inset_0_0_100px_rgba(255,255,255,0.5)] z-[55] flex flex-col items-center justify-center opacity-0 pointer-events-none transition-all duration-500 overflow-y-auto py-10 pt-20">
        <div class="flex flex-col items-center space-y-5 text-center my-auto w-full px-6 relative z-10">
            <a href="<?php echo $path_prefix; ?>index.php" class="<?php echo getMobileNavLinkClasses('index.php'); ?>">Home</a>
            <a href="<?php echo $path_prefix; ?>about.php" class="<?php echo getMobileNavLinkClasses('about.php'); ?>">About Us</a>
            
            <!-- Mobile Products Accordion -->
            <div class="w-full border-b border-brand-light/20 pb-3 flex flex-col">
                <button class="flex justify-center items-center gap-2 w-full text-2xl font-black <?php echo (isActive('products.php') || $current_dir === 'products') ? 'text-brand-red' : 'text-brand-dark hover:text-brand-red'; ?> transition-colors" onclick="toggleMobileAccordion('mobile-products-menu', this)">
                    Products <i class="ph-bold ph-caret-down text-lg transition-transform duration-300 <?php echo ($current_dir === 'products') ? 'rotate-180' : ''; ?>"></i>
                </button>
                <div id="mobile-products-menu" class="<?php echo ($current_dir === 'products') ? 'flex' : 'hidden'; ?> flex-col gap-3 pt-4 px-2 items-center">
                    <a href="<?php echo $path_prefix; ?>products/indoor-video-walls.php" class="<?php echo getMobileDropdownItemClasses('indoor-video-walls.php'); ?>">Indoor Video Walls</a>
                    <a href="<?php echo $path_prefix; ?>products/outdoor-video-walls.php" class="<?php echo getMobileDropdownItemClasses('outdoor-video-walls.php'); ?>">Outdoor Video Walls</a>
                    <a href="<?php echo $path_prefix; ?>products/creative-displays.php" class="<?php echo getMobileDropdownItemClasses('creative-displays.php'); ?>">Creative Displays</a>
                    <a href="<?php echo $path_prefix; ?>products/vehicle-advertising-displays.php" class="<?php echo getMobileDropdownItemClasses('vehicle-advertising-displays.php'); ?>">Vehicle Advertising Displays</a>
                    <a href="<?php echo $path_prefix; ?>products/3d-video-walls.php" class="<?php echo getMobileDropdownItemClasses('3d-video-walls.php'); ?>">3D Video Walls</a>
                    <a href="<?php echo $path_prefix; ?>products/industrial-displays.php" class="<?php echo getMobileDropdownItemClasses('industrial-displays.php'); ?>">Industrial Displays</a>
                    <div class="border-t border-brand-light/20 w-1/2 my-1"></div>
                    <a href="<?php echo $path_prefix; ?>products.php" class="mobile-link text-base font-bold text-brand-red flex items-center justify-center gap-1">View All Products <i class="ph-bold ph-arrow-right"></i></a>
                </div>
            </div>

            <!-- Mobile Solutions Accordion -->
            <div class="w-full border-b border-brand-light/20 pb-3 flex flex-col">
                <button class="flex justify-center items-center gap-2 w-full text-2xl font-black <?php echo (isActive('solutions.php') || $current_dir === 'solutions') ? 'text-brand-red' : 'text-brand-dark hover:text-brand-red'; ?> transition-colors" onclick="toggleMobileAccordion('mobile-solutions-menu', this)">
                    Solutions <i class="ph-bold ph-caret-down text-lg transition-transform duration-300 <?php echo ($current_dir === 'solutions') ? 'rotate-180' : ''; ?>"></i>
                </button>
                <div id="mobile-solutions-menu" class="<?php echo ($current_dir === 'solutions') ? 'flex' : 'hidden'; ?> flex-col gap-3 pt-4 px-2 items-center">
                    <a href="<?php echo $path_prefix; ?>solutions/advertising-solutions.php" class="<?php echo getMobileDropdownItemClasses('advertising-solutions.php'); ?>">Advertising</a>
                    <a href="<?php echo $path_prefix; ?>solutions/bus-solutions.php" class="<?php echo getMobileDropdownItemClasses('bus-solutions.php'); ?>">Bus Solutions</a>
                    <a href="<?php echo $path_prefix; ?>solutions/educational-institution.php" class="<?php echo getMobileDropdownItemClasses('educational-institution.php'); ?>">Educational Institutions</a>
                    <a href="<?php echo $path_prefix; ?>solutions/hospitals-video-walls.php" class="<?php echo getMobileDropdownItemClasses('hospitals-video-walls.php'); ?>">Hospitals Video Walls</a>
                    <a href="<?php echo $path_prefix; ?>solutions/highways-traffic.php" class="<?php echo getMobileDropdownItemClasses('highways-traffic.php'); ?>">Highways & Traffic Solutions</a>
                    <a href="<?php echo $path_prefix; ?>solutions/retail-solutions.php" class="<?php echo getMobileDropdownItemClasses('retail-solutions.php'); ?>">Retail</a>
                    <a href="<?php echo $path_prefix; ?>solutions/restaurants-pubs.php" class="<?php echo getMobileDropdownItemClasses('restaurants-pubs.php'); ?>">Restaurants & Pubs</a>
                    <a href="<?php echo $path_prefix; ?>solutions/media-entertainment.php" class="<?php echo getMobileDropdownItemClasses('media-entertainment.php'); ?>">Media & Entertainment</a>
                    <a href="<?php echo $path_prefix; ?>solutions/worship-solutions.php" class="<?php echo getMobileDropdownItemClasses('worship-solutions.php'); ?>">Worship</a>
                    <div class="border-t border-brand-light/20 w-1/2 my-1"></div>
                    <a href="<?php echo $path_prefix; ?>solutions.php" class="mobile-link text-base font-bold text-brand-red flex items-center justify-center gap-1">View All Solutions <i class="ph-bold ph-arrow-right"></i></a>
                </div>
            </div>

            <a href="<?php echo $path_prefix; ?>blogs.php" class="<?php echo getMobileNavLinkClasses('blogs.php', 'blogs'); ?>">Blogs</a>
            <a href="<?php echo $path_prefix; ?>downloads.php" class="<?php echo getMobileNavLinkClasses('downloads.php'); ?>">Downloads</a>
            <div class="flex flex-col gap-3 pt-4 w-full max-w-sm mx-auto">
                <a href="<?php echo $path_prefix; ?>join.php" class="mobile-link font-bold text-sm uppercase tracking-widest text-brand-dark bg-brand-light/20 py-3 rounded-xl text-center w-full">Join Us</a>
                <a href="<?php echo $path_prefix; ?>signin.php" class="mobile-link font-bold text-sm uppercase tracking-widest text-brand-dark bg-brand-light/20 py-3 rounded-xl text-center w-full">Sign In</a>
                <a href="https://cpq.finedots.in" class="text-brand-dark font-bold text-[11px] tracking-widest uppercase hover:text-brand-red transition-colors">Price</a>          
                </div>
            <a href="<?php echo $path_prefix; ?>contact.php" class="mobile-link mt-4 bg-brand-red text-white px-10 py-4 rounded-full font-black text-sm tracking-widest uppercase shadow-glow w-full max-w-sm"><?php echo $action_btn_text; ?></a>
        </div>
    </div>
