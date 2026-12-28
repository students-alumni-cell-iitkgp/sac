<?php
/*
OLD SAC NAVBAR IMPLEMENTATION – PRESERVED
==========================================================================
The original navbar.php markup is preserved verbatim inside this PHP block
comment so nothing executes and no bytes are sent to the browser.
To restore the old navbar, remove the new implementation below and
uncomment this block (removing the space in any '* /' closer).
==========================================================================

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
	<meta charset="utf-8">
	<title></title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
	<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
	<!--<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>-->
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="css/navbarNew.css">
	<style>
		@media (max-width:426px) {
			.container-fluid {
				width: 100vw;
			}
		}
		.show{
			display:block;
		}
	</style>
	
		<script>
			document.addEventListener('DOMContentLoaded', () => {
				const eventsDropdown = document.getElementById('eventsDropdown');
				const dropdownMenu = eventsDropdown.nextElementSibling;
				const dropdown_menu=document.getElementsByClassName('dropdown-menu')

				eventsDropdown.addEventListener('click', (e) => {
					e.preventDefault(); // Prevent default anchor behavior
					if (dropdownMenu.classList.contains('show')) {
						console.log(dropdownMenu.classList)
						dropdownMenu.classList.remove('show'); // Close dropdown
					} else {
						dropdownMenu.classList.add('show'); // Open dropdown
					}
				});

				// Close dropdown when clicking anywhere else
				document.addEventListener('click', (e) => {
					if (!eventsDropdown.contains(e.target) && !dropdownMenu.contains(e.target)) {
						dropdownMenu.classList.remove('show');
					}
				});
			});
	</script>

	
</head>

<body>
	<nav class="navbar sticky-top navbar-expand-lg navbar-light bg-light" style="width: 100vw;">

		<div class="container-fluid">
			<a class="navbar-brand" href="index.php"><img src="img/latestlogo.webp"></a>
			<!-- <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main_nav"
				aria-expanded="false" aria-label="Toggle navigation"> -->
			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="navbar-collapse collapse justify-content-end" id="navbarNavDropdown">
				<ul class="navbar-nav ml-auto">
					<li class="nav-item active"> <a class="nav-link" href="index.php">Home </a> </li>
					<li class="nav-item dropdown">
						<a class="nav-link" href="#" data-bs-toggle="dropdown" > Events </a>
						<div>
							<ul class="dropdown-menu">
								<li><a class="dropdown-item" href="alumni_talks.php"> Alumni Talks </a></li>
								<li><a class="dropdown-item" href="alvida.php"> Alvida </a></li>
								<li><a class="dropdown-item" href="aam22.php">Annual Alumni Meet </a></li>
								<li><a class="dropdown-item" href="homecoming2022.php"> Homecoming </a></li>
								<li><a class="dropdown-item" href="leadershipsummit.php"> Leadership Summit </a></li>
								<li><a class="dropdown-item" href="phonathon.php"> Phonathon </a></li>
								<li><a class="dropdown-item" href="sam.php"> Student Alumni Meet </a></li>
							</ul>
						</div>

					</li>
					

					<li class="nav-item dropdown">
						<a class="nav-link" href="#" data-bs-toggle="dropdown"> Initiatives </a>
						<ul class="dropdown-menu">
							<li><a class="dropdown-item" href="acap.php"> ACAP</a></li>
							<li><a class="dropdown-item" href="affinity.php"> Affinity Programme </a></li>
							<li><a class="dropdown-item" href="https://studentsalumnicell-iitkgp.medium.com/" target="_blank"> Alumni Blog </a></li>
							<li><a class="dropdown-item" href="myimprint.php"> My Imprint </a></li>
							<li><a class="dropdown-item" href="mentorship.php"> SAMP</a></li>
							<li><a class="dropdown-item" href="sparc.php"> SPARC </a></li>
						</ul>
					</li>
					<li class="nav-item dropdown">
						<a class="nav-link" href="#" data-bs-toggle="dropdown"> Publications </a>
						<ul class="dropdown-menu">
							<li><a class="dropdown-item" href="https://sac.iitkgp.ac.in/TempoShout_2026.pdf" target="_blank"> Tempo Shout </a></li>
							<li><a class="dropdown-item" href="yearbook.php"> Yearbook </a></li>
							<li><a class="dropdown-item" href="YOY.php"> YOY </a></li>

						</ul>
					</li>
					<li class="nav-item"><a class="nav-link" href="team.php"> The Team </a></li>
					<!-- <li class="nav-item"><a class="nav-link" href="signup.php"> Alumni-Reg </a></li> -->
					<li class="nav-item dropdown">
						<a class="nav-link" href="#" data-bs-toggle="dropdown"> Sponsors </a>
						<ul class="dropdown-menu">
							<li><a class="dropdown-item" href="sponsors2026.php"> 2026 </a></li>
							<li><a class="dropdown-item" href="sponsors2025.php"> 2025 </a></li>
							<li><a class="dropdown-item" href="sponsors2023.php"> 2023 </a></li>
							<li><a class="dropdown-item" href="sponsors2021.php"> 2021 </a></li>
							<li><a class="dropdown-item" href="sponsors.php"> 2020 </a></li>
							<li><a class="dropdown-item" href="sponsors2019.php"> 2019 </a></li>
							<li><a class="dropdown-item" href="sponsors2018.php"> 2018 </a></li>
							<li><a class="dropdown-item" href="sponsors2017.php"> 2017</a></li>
							<li><a class="dropdown-item" href="sponsors2016.php"> 2016 </a></li>
							<li><a class="dropdown-item" href="sponsors2015.php"> 2015 </a></li>
							<li><a class="dropdown-item" href="sponsors2014.php"> 2014 </a></li>
							<li><a class="dropdown-item" href="sponsors2013.php"> 2013 </a></li>
							<li><a class="dropdown-item" href="sponsors2012.php"> 2012 </a></li>
						</ul>
					</li>
					<!-- <div class="btnAam"><li class="aamBtn"> <a class="nav-btn aamBtn" href="./aam22_portal/home_aam.php">AAM Registration</a> </li></div> -->
					
				</ul>
			</div>
		</div>

	</nav>
</body>

</html>
*/
?>
<?php
if (!function_exists('sac_nav_esc')) {
    function sac_nav_esc($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('sac_nav_icon')) {
    function sac_nav_icon($name, $size = 18) {
        $s = (int) $size;
        $paths = [
            'menu' => '<line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>',
            'x' => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
            'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>',
            'moon' => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
            'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        ];
        $inner = isset($paths[$name]) ? $paths[$name] : '';
        return '<svg class="sac-icon" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
    }
}

$sac_current_page = strtolower(basename(isset($_SERVER['PHP_SELF']) ? $_SERVER['PHP_SELF'] : 'index.php'));
if ($sac_current_page === '') {
    $sac_current_page = 'index.php';
}
$sac_is_home = ($sac_current_page === 'index.php');

$sac_nav_items = [
    [
        'label' => 'Home',
        'href' => 'index.php',
        'match' => ['index.php', 'home.php'],
        'children' => [],
    ],
    [
        'label' => 'Events',
        'href' => 'aam22.php',
        'match' => [
            'alumni_talks.php', 'alvida.php', 'aam.php', 'aam18.php', 'aam19.php',
            'aam20.php', 'aam21.php', 'aam22.php', 'homecoming.php', 'homecoming2022.php',
            'leadershipsummit.php', 'phonathon.php', 'sam.php', 'reunion.php',
        ],
        'children' => [
            ['label' => 'Alumni Talks', 'href' => 'alumni_talks.php'],
            ['label' => 'Alvida', 'href' => 'alvida.php'],
            ['label' => 'Annual Alumni Meet', 'href' => 'aam22.php'],
            ['label' => 'Homecoming', 'href' => 'homecoming2022.php'],
            ['label' => 'Leadership Summit', 'href' => 'leadershipsummit.php'],
            ['label' => 'Phonathon', 'href' => 'phonathon.php'],
            ['label' => 'Student Alumni Meet', 'href' => 'sam.php'],
        ],
    ],
    [
        'label' => 'Initiatives',
        'href' => 'mentorship.php',
        'match' => ['acap.php', 'acap_registration.php', 'affinity.php', 'myimprint.php', 'mentorship.php', 'mentorship19.php', 'sparc.php', 'samp.php'],
        'children' => [
            ['label' => 'ACAP', 'href' => 'acap.php'],
            ['label' => 'Affinity Programme', 'href' => 'affinity.php'],
            ['label' => 'Alumni Blog', 'href' => 'https://studentsalumnicell-iitkgp.medium.com/', 'external' => true],
            ['label' => 'My Imprint', 'href' => 'myimprint.php'],
            ['label' => 'SAMP', 'href' => 'mentorship.php'],
            ['label' => 'SPARC', 'href' => 'sparc.php'],
        ],
    ],
    [
        'label' => 'Publications',
        'href' => 'yearbook.php',
        'match' => ['yearbook.php', 'yoy.php'],
        'children' => [
            ['label' => 'Tempo Shout', 'href' => 'TempoShout_2026.pdf', 'external' => true],
            ['label' => 'Yearbook', 'href' => 'yearbook.php'],
            ['label' => 'YOY', 'href' => 'YOY.php'],
        ],
    ],
    [
        'label' => 'The Team',
        'href' => 'team.php',
        'match' => ['team.php'],
        'children' => [],
    ],
    [
        'label' => 'Sponsors',
        'href' => 'sponsors2026.php',
        'compact' => true,
        'match' => [
            'sponsors2026.php', 'sponsors2025.php', 'sponsors2023.php', 'sponsors2021.php',
            'sponsors.php', 'sponsors2019.php', 'sponsors2018.php', 'sponsors2017.php',
            'sponsors2016.php', 'sponsors2015.php', 'sponsors2014.php', 'sponsors2013.php',
            'sponsors2012.php',
        ],
        'children' => [
            ['label' => '2026', 'href' => 'sponsors2026.php'],
            ['label' => '2025', 'href' => 'sponsors2025.php'],
            ['label' => '2023', 'href' => 'sponsors2023.php'],
            ['label' => '2021', 'href' => 'sponsors2021.php'],
            ['label' => '2020', 'href' => 'sponsors.php'],
            ['label' => '2019', 'href' => 'sponsors2019.php'],
            ['label' => '2018', 'href' => 'sponsors2018.php'],
            ['label' => '2017', 'href' => 'sponsors2017.php'],
            ['label' => '2016', 'href' => 'sponsors2016.php'],
            ['label' => '2015', 'href' => 'sponsors2015.php'],
            ['label' => '2014', 'href' => 'sponsors2014.php'],
            ['label' => '2013', 'href' => 'sponsors2013.php'],
            ['label' => '2012', 'href' => 'sponsors2012.php'],
        ],
    ],
];
?>
<!-- UNIFIED SAC NAVBAR -->
<?php if (!$sac_is_home): ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<?php endif; ?>
<link rel="stylesheet" href="css/sac-navbar.css?v=9">
<link rel="stylesheet" href="css/sac-footer.css?v=10">
<link rel="stylesheet" href="css/sac-mobile.css?v=1">
<?php if (!$sac_is_home): ?>
<link rel="stylesheet" href="css/sac-page-theme.css?v=12">
<script src="js/sac-reveal.js?v=2" defer></script>
<script>
    (function () {
        try {
            var saved = window.localStorage.getItem("sac-theme");
            var theme = (saved === "light" || saved === "dark") ? saved : "light";
            document.documentElement.setAttribute("data-theme", theme);
            document.documentElement.style.colorScheme = theme;
        } catch (e) {}
    })();
</script>
<?php endif; ?>

<div class="sac-header" role="banner">
    <div class="sac-header-inner">
        <a class="sac-brand" href="index.php" aria-label="Students' Alumni Cell, IIT Kharagpur — Home">
            <img class="sac-brand-logo" src="img/kgp_logo.webp" alt="IIT Kharagpur Emblem" width="44" height="48">
            <span class="sac-brand-text">
                <span class="sac-brand-title">Students' Alumni Cell</span>
                <span class="sac-brand-subtitle">IIT Kharagpur</span>
            </span>
        </a>

        <div class="sac-nav-end">
            <div class="sac-desktop-nav" role="navigation" aria-label="Primary navigation">
                <?php foreach ($sac_nav_items as $idx => $item): ?>
                    <?php
                        $is_section_active = in_array($sac_current_page, $item['match'], true);
                    ?>
                    <?php if (empty($item['children'])): ?>
                        <div class="sac-nav-item">
                            <a
                                class="sac-nav-link"
                                href="<?php echo sac_nav_esc($item['href']); ?>"
                                <?php echo $is_section_active ? 'aria-current="page"' : ''; ?>
                            ><?php echo sac_nav_esc($item['label']); ?></a>
                        </div>
                    <?php else: ?>
                        <div class="sac-nav-item" data-dropdown>
                            <button
                                class="sac-nav-trigger<?php echo $is_section_active ? ' is-active' : ''; ?>"
                                type="button"
                                aria-expanded="false"
                                aria-haspopup="true"
                                aria-controls="sac-dropdown-<?php echo (int) $idx; ?>"
                            >
                                <?php echo sac_nav_esc($item['label']); ?>
                                <span class="sac-nav-caret" aria-hidden="true"><?php echo sac_nav_icon('chevron-down', 14); ?></span>
                            </button>
                            <ul
                                class="sac-dropdown<?php echo !empty($item['compact']) ? ' sac-dropdown--compact' : ''; ?>"
                                id="sac-dropdown-<?php echo (int) $idx; ?>"
                            >
                                <?php foreach ($item['children'] as $child): ?>
                                    <?php
                                        $child_page = strtolower(basename($child['href']));
                                        $is_child_active = empty($child['external']) && ($sac_current_page === $child_page);
                                    ?>
                                    <li>
                                        <a
                                            class="sac-dropdown-link"
                                            href="<?php echo sac_nav_esc($child['href']); ?>"
                                            <?php echo $is_child_active ? 'aria-current="page"' : ''; ?>
                                            <?php echo !empty($child['external']) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                                        ><?php echo sac_nav_esc($child['label']); ?></a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <div class="sac-header-actions">
                <button
                    class="sac-theme-toggle"
                    id="sacThemeToggle"
                    type="button"
                    aria-label="Switch to dark theme"
                    aria-pressed="false"
                    title="Switch to dark theme"
                >
                    <?php echo sac_nav_icon('sun', 14); ?>
                    <?php echo sac_nav_icon('moon', 14); ?>
                    <span class="sac-theme-thumb" aria-hidden="true">
                        <span class="sac-icon-sun"><?php echo sac_nav_icon('sun', 13); ?></span>
                        <span class="sac-icon-moon"><?php echo sac_nav_icon('moon', 13); ?></span>
                    </span>
                </button>

                <button
                    class="sac-mobile-menu-btn"
                    id="sacMobileMenuBtn"
                    type="button"
                    aria-label="Toggle navigation menu"
                    aria-expanded="false"
                    aria-controls="sacMobileNav"
                >
                    <span class="sac-icon-menu"><?php echo sac_nav_icon('menu', 22); ?></span>
                    <span class="sac-icon-close"><?php echo sac_nav_icon('x', 22); ?></span>
                </button>
            </div>
        </div>
    </div>

    <div class="sac-mobile-nav" id="sacMobileNav" role="navigation" aria-label="Mobile navigation" aria-hidden="true" hidden>
        <?php foreach ($sac_nav_items as $idx => $item): ?>
            <?php $is_section_active = in_array($sac_current_page, $item['match'], true); ?>
            <?php if (empty($item['children'])): ?>
                <a
                    class="sac-mobile-link"
                    href="<?php echo sac_nav_esc($item['href']); ?>"
                    <?php echo $is_section_active ? 'aria-current="page"' : ''; ?>
                ><?php echo sac_nav_esc($item['label']); ?></a>
            <?php else: ?>
                <button
                    class="sac-mobile-trigger<?php echo $is_section_active ? ' is-active' : ''; ?>"
                    type="button"
                    aria-expanded="false"
                    aria-controls="sac-mobile-sub-<?php echo (int) $idx; ?>"
                >
                    <span><?php echo sac_nav_esc($item['label']); ?></span>
                    <span class="sac-nav-caret" aria-hidden="true"><?php echo sac_nav_icon('chevron-down', 16); ?></span>
                </button>
                <ul class="sac-mobile-submenu" id="sac-mobile-sub-<?php echo (int) $idx; ?>">
                    <?php foreach ($item['children'] as $child): ?>
                        <?php
                            $child_page = strtolower(basename($child['href']));
                            $is_child_active = empty($child['external']) && ($sac_current_page === $child_page);
                        ?>
                        <li>
                            <a
                                class="sac-mobile-sublink"
                                href="<?php echo sac_nav_esc($child['href']); ?>"
                                <?php echo $is_child_active ? 'aria-current="page"' : ''; ?>
                                <?php echo !empty($child['external']) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                            ><?php echo sac_nav_esc($child['label']); ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
<script src="js/sac-navbar.js?v=3" defer></script>
