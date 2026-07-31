<?php
// Dynamic Content for the Hero and Header
$navItems = ['Solutions', 'Products', 'Company', 'Sustainability'];
$topNavItems = ['Press', 'Investors', 'Careers', 'Contact'];

$heroSlides = [
    [
        'title' => 'Exploring the Deltaverse for AI Data Center Solutions',
        'image' => 'https://filecenter.deltaww.com/index/images/202606021721375870001.jpg',
        'link' => '#'
    ],
    [
        'title' => 'Greening Intelligence: Charting the future of Sustainable AI',
        'image' => 'https://filecenter.deltaww.com/index/images/202511281006266428001.jpg',
        'link' => '#'
    ],
    [
        'title' => 'Exploring Energy’s Frontier Across Buildings and AI',
        'image' => 'https://filecenter.deltaww.com/index/images/202605051228110915001.jpg',
        'link' => '#'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delta Electronics - Premium Clone</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Header Section -->
    <header class="header">
        <div class="top-bar"></div>
        <div class="header-container">
            <div class="logo">
                <a href="#"><img src="https://www.deltaww.com/images/delta_logo.png" alt="Delta Logo" width="150"></a>
            </div>
            
            <div class="nav-wrapper">
                <div class="top-nav">
                    <ul>
                        <?php foreach($topNavItems as $item): ?>
                            <li><a href="#"><?= htmlspecialchars($item) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <nav class="main-nav">
                    <ul>
                        <?php foreach($navItems as $item): ?>
                            <li><a href="#"><?= htmlspecialchars($item) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            </div>

            <div class="header-icons">
                <!-- Search Icon -->
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="#646464" stroke-width="2"><path d="M21 21L16.1667 16.1667M18.7778 9.88889C18.7778 14.7981 14.7981 18.7778 9.88889 18.7778C4.97969 18.7778 1 14.7981 1 9.88889C1 4.97969 4.97969 1 9.88889 1C14.7981 1 18.7778 4.97969 18.7778 9.88889Z" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                <!-- Globe Icon -->
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="#646464" stroke-width="2"><path d="M21 11C21 16.5228 16.5228 21 11 21M21 11C21 5.47715 16.5228 1 11 1M21 11H1M11 21C5.47715 21 1 16.5228 1 11M11 21C13.5013 18.2616 14.9228 14.708 15 11C14.9228 7.29203 13.5013 3.73835 11 1M11 21C8.49872 18.2616 7.07725 14.708 7 11C7.07725 7.29203 8.49872 3.73835 11 1M1 11C1 5.47715 5.47715 1 11 1" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="slider" id="slider">
            <?php foreach($heroSlides as $index => $slide): ?>
                <div class="slide <?= $index === 0 ? 'active' : '' ?>" style="background-image: url('<?= htmlspecialchars($slide['image']) ?>');">
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <h2><?= htmlspecialchars($slide['title']) ?></h2>
                        <a href="<?= htmlspecialchars($slide['link']) ?>" class="btn-primary">Discover More</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="slider-controls">
            <button class="prev-btn" id="prevBtn">&#10094;</button>
            <button class="next-btn" id="nextBtn">&#10095;</button>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>
