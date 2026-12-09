<?php
/**
 * PHASE 1 DEMONSTRATION DATA — not connected to any database.
 *
 * Page names, URLs, image paths, download files and testimonial text were read
 * from the current website source so the screens look familiar. Everything
 * else (statuses, dates, editors, counts, activity, users, comments, trash
 * items) is invented for the UI preview and is labelled as demo data on screen.
 * Phase 2/3 replaces this file with real queries against the cms_* tables.
 */

function demo_products(): array
{
    return [
        ['id' => 1, 'name' => 'Indoor Video Walls', 'category' => 'Indoor Video Walls', 'url' => '/products/indoor-video-walls', 'thumb' => 'assets/images/products-images/indoor/hero1.webp', 'status' => 'published', 'order' => 1, 'updated' => '2026-12-08 16:42', 'by' => 'Demo Marketing Admin', 'pitch' => 'P2.5, P2, P1.86, P1.56', 'brightness' => '800-1000 Nits', 'refresh' => '3840 Hz'],
        ['id' => 2, 'name' => 'Outdoor Video Walls', 'category' => 'Outdoor Video Walls', 'url' => '/products/outdoor-video-walls', 'thumb' => 'assets/images/solutions-images/outdoor-door-advertising/1.webp', 'status' => 'published', 'order' => 2, 'updated' => '2026-12-07 11:05', 'by' => 'Demo Super Admin', 'pitch' => 'P3, P4, P5, P6', 'brightness' => '', 'refresh' => ''],
        ['id' => 3, 'name' => 'Creative Displays', 'category' => 'Creative Displays', 'url' => '/products/creative-displays', 'thumb' => 'assets/images/products-images/creative-displays/hero1.webp', 'status' => 'draft', 'order' => 3, 'updated' => '2026-12-06 18:20', 'by' => 'Demo Content Editor', 'pitch' => 'P1.8, P2, P2.5, P3', 'brightness' => '', 'refresh' => ''],
        ['id' => 4, 'name' => 'Vehicle Advertising Displays', 'category' => 'Vehicle Advertising Displays', 'url' => '/products/vehicle-advertising-displays', 'thumb' => 'assets/images/products-images/vehicles/hero1.webp', 'status' => 'published', 'order' => 4, 'updated' => '2026-12-04 09:12', 'by' => 'Demo Marketing Admin', 'pitch' => 'P3, P4, P5, P6', 'brightness' => '', 'refresh' => ''],
        ['id' => 5, 'name' => '3D Video Walls', 'category' => '3D Video Walls', 'url' => '/products/3d-video-walls', 'thumb' => 'assets/images/products-images/3d-walls/hero1.webp', 'status' => 'published', 'order' => 5, 'updated' => '2026-12-02 14:30', 'by' => 'Demo Super Admin', 'pitch' => '', 'brightness' => '', 'refresh' => ''],
        ['id' => 6, 'name' => 'Industrial Displays', 'category' => 'Industrial Displays', 'url' => '/products/industrial-displays', 'thumb' => 'assets/images/products-images/industrial-displays/16.webp', 'status' => 'hidden', 'order' => 6, 'updated' => '2026-11-28 10:02', 'by' => 'Demo Marketing Admin', 'pitch' => '', 'brightness' => '', 'refresh' => ''],
    ];
}

function demo_product_categories(): array
{
    return ['Indoor Video Walls', 'Outdoor Video Walls', 'Creative Displays', 'Vehicle Advertising Displays', '3D Video Walls', 'Industrial Displays'];
}

function demo_solutions(): array
{
    $rows = [
        ['Advertising', 'Advertising', '/solutions/advertising-solutions', 'assets/images/solutions-images/cloud-advertising/28.webp', 'published'],
        ['Bus Solutions', 'Transport', '/solutions/bus-solutions', 'assets/images/solutions-images/bus-route/16.webp', 'published'],
        ['Educational Institutions', 'Education', '/solutions/educational-institution', 'assets/images/solutions-images/indoor-colleges/hero1.webp', 'published'],
        ['Hospitals Video Walls', 'Healthcare', '/solutions/hospitals-video-walls', 'assets/images/solutions-images/outdoor-hospital/1.webp', 'draft'],
        ['Highways & Traffic Solutions', 'Transport', '/solutions/highways-traffic', 'assets/images/solutions-images/highways/10.webp', 'published'],
        ['Retail', 'Retail', '/solutions/retail-solutions', 'assets/images/solutions-images/indoor-malls/12.webp', 'published'],
        ['Restaurants & Pubs', 'Hospitality', '/solutions/restaurants-pubs', 'assets/images/solutions-images/schools/indoor/24.webp', 'hidden'],
        ['Media & Entertainment', 'Entertainment', '/solutions/media-entertainment', 'assets/images/solutions-images/theatre/1.webp', 'published'],
        ['Worship', 'Worship', '/solutions/worship-solutions', 'assets/images/solutions-images/church/33.webp', 'published'],
    ];
    $editors = ['Demo Super Admin', 'Demo Marketing Admin', 'Demo Content Editor'];
    $out = [];
    foreach ($rows as $i => $r) {
        $out[] = ['id' => $i + 1, 'name' => $r[0], 'category' => $r[1], 'url' => $r[2], 'thumb' => $r[3], 'status' => $r[4], 'order' => $i + 1, 'updated' => date('Y-m-d H:i', strtotime('2026-12-08 15:00') - $i * 97000), 'by' => $editors[$i % 3]];
    }
    return $out;
}

function demo_blogs(): array
{
    return [
        ['id' => 1, 'source' => 'local', 'title' => 'Transforming Spaces with LED Video Walls: The Future of Visual Communication', 'author' => 'FineDots Team', 'category' => 'Industry Insights', 'tags' => ['LED video walls', 'Retail'], 'published' => '2026-10-14', 'updated' => '2026-12-05 12:10', 'status' => 'published', 'comments' => 4, 'cover' => 'blogs/1.webp', 'url' => '/blogs/transforming-spaces-with-led-video-walls-the-future-of-visual-communication'],
        ['id' => 2, 'source' => 'local', 'title' => 'How LED Video Walls Are Revolutionizing Retail, Worship & Advertising Spaces', 'author' => 'FineDots Team', 'category' => 'Applications', 'tags' => ['Worship', 'Advertising'], 'published' => '2026-09-02', 'updated' => '2026-11-30 17:45', 'status' => 'published', 'comments' => 2, 'cover' => 'assets/images/solutions-images/church/33.webp', 'url' => '/blogs/how-led-video-walls-are-revolutionizing-retail-worship-advertising-spaces'],
        ['id' => 3, 'source' => 'zoho', 'title' => 'Example Zoho Sites post (demo row — titles load from the live feed in Phase 5)', 'author' => 'Zoho author', 'category' => 'Zoho Sites', 'tags' => [], 'published' => '2026-11-21', 'updated' => '2026-11-21 10:00', 'status' => 'published', 'comments' => null, 'cover' => 'assets/images/solutions-images/cloud-advertising/28.webp', 'url' => 'https://finedots.zohosites.in/blogs'],
        ['id' => 4, 'source' => 'local', 'title' => 'Choosing the Right Pixel Pitch for Your Venue (demo draft)', 'author' => 'Demo Content Editor', 'category' => 'Buying Guides', 'tags' => ['Pixel pitch'], 'published' => '', 'updated' => '2026-12-08 19:02', 'status' => 'draft', 'comments' => 0, 'cover' => 'assets/images/products-images/indoor/15.webp', 'url' => ''],
    ];
}

function demo_comments(): array
{
    return [
        ['id' => 1, 'blog' => 'Transforming Spaces with LED Video Walls', 'name' => 'Demo Visitor A', 'email' => 'visitor-a@example.com', 'text' => 'Demo comment: Very informative article. Do you also provide installation outside Tamil Nadu?', 'date' => '2026-12-07 14:22', 'status' => 'pending'],
        ['id' => 2, 'blog' => 'Transforming Spaces with LED Video Walls', 'name' => 'Demo Visitor B', 'email' => '', 'text' => 'Demo comment: Helpful comparison of indoor and outdoor panels.', 'date' => '2026-12-05 09:41', 'status' => 'approved'],
        ['id' => 3, 'blog' => 'How LED Video Walls Are Revolutionizing Retail…', 'name' => 'Demo Visitor C', 'email' => 'visitor-c@example.com', 'text' => 'Demo comment: What is the typical lifespan of these screens?', 'date' => '2026-12-03 18:05', 'status' => 'approved', 'reply' => 'Demo reply: Typically 100,000 hours of operation with proper maintenance.'],
        ['id' => 4, 'blog' => 'How LED Video Walls Are Revolutionizing Retail…', 'name' => 'Demo Visitor D', 'email' => '', 'text' => 'Demo comment flagged as spam.', 'date' => '2026-12-01 03:12', 'status' => 'hidden'],
    ];
}

function demo_downloads(): array
{
    return [
        ['id' => 1, 'title' => 'Indoor Video Walls', 'category' => 'Brochures & Specs', 'type' => 'PDF', 'file' => 'blogs/p2-5-indoor-video-wall.pdf', 'external' => '', 'size' => '—', 'version' => '', 'order' => 1, 'status' => 'published'],
        ['id' => 2, 'title' => 'Outdoor LED Series Catalog', 'category' => 'Brochures & Specs', 'type' => 'PDF', 'file' => 'blogs/outdoor-video-wall.pdf', 'external' => '', 'size' => '—', 'version' => '', 'order' => 2, 'status' => 'published'],
        ['id' => 3, 'title' => 'Vehicle Advertising LEDs', 'category' => 'Brochures & Specs', 'type' => 'PDF', 'file' => 'blogs/advertising-vehicle-led-screen.pdf', 'external' => '', 'size' => '—', 'version' => '', 'order' => 3, 'status' => 'published'],
        ['id' => 4, 'title' => 'High-Resolution Image 1', 'category' => 'Media Assets', 'type' => 'WEBP', 'file' => 'assets/images/Logos/LED Video Walls (4).webp', 'external' => '', 'size' => '—', 'version' => '', 'order' => 1, 'status' => 'published'],
        ['id' => 5, 'title' => 'High-Resolution Image 2', 'category' => 'Media Assets', 'type' => 'WEBP', 'file' => 'assets/images/Logos/LED Video Walls (2).webp', 'external' => '', 'size' => '—', 'version' => '', 'order' => 2, 'status' => 'published'],
        ['id' => 6, 'title' => 'High-Resolution Image 3', 'category' => 'Media Assets', 'type' => 'WEBP', 'file' => 'assets/images/Logos/LED Video Walls (3).webp', 'external' => '', 'size' => '—', 'version' => '', 'order' => 3, 'status' => 'published'],
        ['id' => 7, 'title' => 'Huidu Software downloads', 'category' => 'Manuals & Software', 'type' => 'Link', 'file' => '', 'external' => 'https://www.hdwell.com/Download/index_100000010795715.html#download', 'size' => '—', 'version' => '', 'order' => 1, 'status' => 'published'],
        ['id' => 8, 'title' => 'LED Cloud', 'category' => 'Manuals & Software', 'type' => 'Link', 'file' => '', 'external' => 'https://led-cloud.com/#/Account/Login', 'size' => '—', 'version' => '', 'order' => 2, 'status' => 'published'],
    ];
}

/** Testimonial text below is copied from the current CLIENT TRUST section of index.php. */
function demo_testimonials(): array
{
    $rows = [
        ['Thangaraja D', '3 reviews', 'I have a great experience to Grand LED. I purchased size 6.2×3.2, P 2.5 Qiangli product. Good quality and safe transportation delivery. Very good approach. Thanks to Prabhakaran.'],
        ['Ram Kumar', 'Local Guide · 9 reviews', 'Grand LED is definitely my favourite place to buy LED scrolling boards. I\'ve ordered 2 boards from them, excellent quality products, shipped carefully. They offer best products at a reasonable price. Owner Mr. Prabhakaran is very helpful and I\'m happy to be their customer. Keep up the great work.'],
        ['Serman Ravindran', 'Local Guide · 3 reviews', 'I have bought an video wall for my amusement park at Theni from Grand LED.I am very much satisfied by their service from the beginning of my enquiry till the installation.Their guidance in choosing the product is commendable.I absolutely recommend Grand LED.'],
        ['Mohan Kumar', '4 reviews', 'They provide immediate assistance to customers whenever required. At the same time, they identify the problem and promptly send the appropriate engineer to resolve it quickly.'],
        ['Abi Karthi', 'Local Guide · 16 reviews', 'Grand Led have done awesome job on installing LED on our place at Madurai. Very much satisfied with their service and approach. Most recommended. Do not have a second thought while you are looking for placing LED boards.'],
        ['Jai Medicals பள்ளிகொண்டா', '3 reviews', 'Excellent service and on time delivery of product'],
        ['Sowmiya Devi', '2 reviews', 'What I loved most is how visible it is from a distance. You don’t need to go near it to read anything — it just pops!'],
    ];
    $out = [];
    foreach ($rows as $i => $r) {
        $out[] = ['id' => $i + 1, 'name' => $r[0], 'subtitle' => $r[1], 'company' => '', 'designation' => '', 'rating' => 5, 'text' => $r[2], 'date' => '', 'order' => $i + 1, 'status' => 'published'];
    }
    return $out;
}

function demo_media(): array
{
    $files = [
        ['assets/images/products-images/indoor/hero1.webp', 'Products', 'image/webp', '214 KB', '2026-11-12'],
        ['assets/images/products-images/creative-displays/hero1.webp', 'Products', 'image/webp', '188 KB', '2026-11-12'],
        ['assets/images/products-images/3d-walls/hero1.webp', 'Products', 'image/webp', '176 KB', '2026-11-10'],
        ['assets/images/products-images/vehicles/hero1.webp', 'Products', 'image/webp', '201 KB', '2026-11-10'],
        ['assets/images/solutions-images/church/33.webp', 'Solutions', 'image/webp', '143 KB', '2026-11-08'],
        ['assets/images/solutions-images/highways/10.webp', 'Solutions', 'image/webp', '162 KB', '2026-11-08'],
        ['assets/images/solutions-images/bus-route/16.webp', 'Solutions', 'image/webp', '120 KB', '2026-11-07'],
        ['assets/images/solutions-images/indoor-malls/12.webp', 'Solutions', 'image/webp', '131 KB', '2026-11-07'],
        ['blogs/1.webp', 'Blogs', 'image/webp', '98 KB', '2026-10-14'],
        ['assets/images/Logos/LED Video Walls (4).webp', 'Downloads', 'image/webp', '305 KB', '2026-10-02'],
        ['blogs/p2-5-indoor-video-wall.pdf', 'Brochures', 'application/pdf', '2.4 MB', '2026-09-30'],
        ['blogs/outdoor-video-wall.pdf', 'Brochures', 'application/pdf', '3.1 MB', '2026-09-30'],
    ];
    $out = [];
    foreach ($files as $i => $f) {
        $out[] = ['id' => $i + 1, 'path' => $f[0], 'name' => basename($f[0]), 'category' => $f[1], 'mime' => $f[2], 'size' => $f[3], 'date' => $f[4], 'used' => $i % 4 !== 3 ? 1 + ($i % 3) : 0, 'alt' => ''];
    }
    return $out;
}

function demo_users(): array
{
    return [
        ['id' => 1, 'name' => 'Demo Super Admin', 'email' => 'superadmin@example.com', 'role' => 'Super Admin', 'status' => 'active', 'last' => '2026-12-09 09:10'],
        ['id' => 2, 'name' => 'Demo Marketing Admin', 'email' => 'marketing@example.com', 'role' => 'Marketing Admin', 'status' => 'active', 'last' => '2026-12-08 17:55'],
        ['id' => 3, 'name' => 'Demo Content Editor', 'email' => 'editor@example.com', 'role' => 'Content Editor', 'status' => 'active', 'last' => '2026-12-08 19:02'],
        ['id' => 4, 'name' => 'Demo Viewer', 'email' => 'viewer@example.com', 'role' => 'Viewer', 'status' => 'disabled', 'last' => '2026-11-20 12:30'],
    ];
}

function demo_roles(): array
{
    return [
        'Super Admin' => 'Full access, users, permissions, settings and permanent deletion.',
        'Marketing Admin' => 'Manage and publish all website content, upload media, view analytics.',
        'Content Editor' => 'Create and edit content, save drafts, preview and submit for approval.',
        'Viewer' => 'Read-only access to the dashboard, content and permitted analytics.',
    ];
}

/** Module => [view, create, edit, publish, delete, permanent] per role */
function demo_permissions(): array
{
    $modules = ['Products', 'Solutions', 'Blogs', 'Downloads', 'Reviews', 'Media', 'Analytics', 'Recycle Bin', 'Users', 'Settings'];
    $out = [];
    foreach ($modules as $m) {
        $admin = !in_array($m, ['Users', 'Settings'], true);
        $content = in_array($m, ['Products', 'Solutions', 'Blogs', 'Downloads', 'Reviews', 'Media'], true);
        $out[$m] = [
            'Super Admin' => [1, 1, 1, 1, 1, 1],
            'Marketing Admin' => [$admin ? 1 : 0, $content ? 1 : 0, $content ? 1 : 0, $content ? 1 : 0, $content || $m === 'Recycle Bin' ? 1 : 0, 0],
            'Content Editor' => [$content ? 1 : 0, $content ? 1 : 0, $content ? 1 : 0, 0, 0, 0],
            'Viewer' => [$m !== 'Users' && $m !== 'Settings' && $m !== 'Recycle Bin' ? 1 : 0, 0, 0, 0, 0, 0],
        ];
    }
    return $out;
}

function demo_trash(): array
{
    return [
        ['id' => 1, 'name' => 'LED Salon Walls (demo)', 'type' => 'Solution', 'by' => 'Demo Marketing Admin', 'date' => '2026-12-06 15:20', 'prev' => 'published'],
        ['id' => 2, 'name' => 'Old Outdoor Brochure 2025 (demo)', 'type' => 'Download', 'by' => 'Demo Super Admin', 'date' => '2026-12-03 11:48', 'prev' => 'published'],
        ['id' => 3, 'name' => 'Untitled blog draft (demo)', 'type' => 'Blog', 'by' => 'Demo Content Editor', 'date' => '2026-11-29 09:02', 'prev' => 'draft'],
        ['id' => 4, 'name' => 'Duplicate testimonial (demo)', 'type' => 'Testimonial', 'by' => 'Demo Marketing Admin', 'date' => '2026-11-25 16:31', 'prev' => 'hidden'],
    ];
}

function demo_activity(): array
{
    return [
        ['2026-12-09 09:10', 'Demo Super Admin', 'login', 'Signed in', ''],
        ['2026-12-08 19:02', 'Demo Content Editor', 'edited', 'Saved draft', 'Blog · Choosing the Right Pixel Pitch for Your Venue'],
        ['2026-12-08 16:42', 'Demo Marketing Admin', 'published', 'Published changes', 'Product · Indoor Video Walls'],
        ['2026-12-08 15:00', 'Demo Super Admin', 'published', 'Published changes', 'Solution · Advertising'],
        ['2026-12-07 11:05', 'Demo Super Admin', 'edited', 'Updated specifications', 'Product · Outdoor Video Walls'],
        ['2026-12-06 18:20', 'Demo Content Editor', 'created', 'Created draft', 'Product · Creative Displays (new revision)'],
        ['2026-12-06 15:20', 'Demo Marketing Admin', 'deleted', 'Moved to Recycle Bin', 'Solution · LED Salon Walls'],
        ['2026-12-05 10:11', 'Demo Marketing Admin', 'uploaded', 'Uploaded media', 'outdoor-video-wall.pdf'],
        ['2026-12-04 12:00', 'Demo Super Admin', 'permissions', 'Changed role', 'Demo Viewer → Viewer'],
        ['2026-12-03 09:30', 'Demo Marketing Admin', 'hidden', 'Hid content', 'Product · Industrial Displays'],
        ['2026-12-02 14:30', 'Demo Super Admin', 'restored', 'Restored from Recycle Bin', 'Testimonial · Abi Karthi'],
    ];
}

function demo_revisions(): array
{
    return [
        ['v' => 7, 'status' => 'draft', 'by' => 'Demo Content Editor', 'date' => '2026-12-08 19:02', 'note' => 'Updated hero subheading'],
        ['v' => 6, 'status' => 'published', 'by' => 'Demo Marketing Admin', 'date' => '2026-12-08 16:42', 'note' => 'Current live version'],
        ['v' => 5, 'status' => 'archived', 'by' => 'Demo Super Admin', 'date' => '2026-12-01 10:15', 'note' => 'Added P1.56 pitch option'],
        ['v' => 4, 'status' => 'archived', 'by' => 'Demo Marketing Admin', 'date' => '2026-11-18 12:40', 'note' => 'Initial import from website'],
    ];
}

function demo_status_counts(): array
{
    $counts = ['published' => 0, 'draft' => 0, 'hidden' => 0];
    foreach ([demo_products(), demo_solutions(), demo_blogs(), demo_downloads(), demo_testimonials()] as $set) {
        foreach ($set as $row) {
            if (isset($counts[$row['status']])) {
                $counts[$row['status']]++;
            }
        }
    }
    return $counts;
}
