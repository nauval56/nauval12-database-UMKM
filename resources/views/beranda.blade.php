<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>PITCHPRO | Elite Mini-Soccer Booking</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;700;800;900&amp;family=Inter:wght@400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary-fixed-variant": "#45455b",
                        "tertiary-fixed-dim": "#c5c7c8",
                        "outline": "#6e7b6b",
                        "surface-tint": "#006e25",
                        "surface-container-highest": "#dbe4ed",
                        "surface-container": "#e6eff8",
                        "on-surface": "#141d23",
                        "error": "#ba1a1a",
                        "on-tertiary": "#ffffff",
                        "secondary-container": "#e2e0fc",
                        "inverse-surface": "#293138",
                        "surface-bright": "#f6faff",
                        "outline-variant": "#bdcab9",
                        "on-tertiary-fixed-variant": "#454748",
                        "on-tertiary-container": "#282b2c",
                        "on-primary-fixed": "#002106",
                        "secondary": "#5d5c74",
                        "tertiary-container": "#909293",
                        "primary-fixed": "#83fc8e",
                        "primary-container": "#28a745",
                        "tertiary-fixed": "#e1e3e4",
                        "inverse-on-surface": "#e9f2fb",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-container": "#00330d",
                        "on-secondary-container": "#63627a",
                        "primary": "#006e25",
                        "on-background": "#141d23",
                        "surface": "#f6faff",
                        "on-tertiary-fixed": "#191c1d",
                        "on-surface-variant": "#3e4a3c",
                        "inverse-primary": "#66df75",
                        "on-error-container": "#93000a",
                        "surface-variant": "#dbe4ed",
                        "on-secondary-fixed": "#1a1a2e",
                        "secondary-fixed-dim": "#c6c4df",
                        "on-primary-fixed-variant": "#00531a",
                        "tertiary": "#5c5f60",
                        "error-container": "#ffdad6",
                        "on-error": "#ffffff",
                        "surface-container-high": "#e0e9f2",
                        "on-secondary": "#ffffff",
                        "on-primary": "#ffffff",
                        "background": "#f6faff",
                        "surface-container-low": "#ecf5fe",
                        "secondary-fixed": "#e2e0fc",
                        "primary-fixed-dim": "#66df75",
                        "surface-dim": "#d2dbe4"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "container-max": "1320px",
                        "margin-mobile": "1rem",
                        "gutter": "1.5rem",
                        "margin-desktop": "2.5rem",
                        "base": "8px"
                    },
                    "fontFamily": {
                        "h1": ["Lexend"],
                        "h2": ["Lexend"],
                        "h3": ["Lexend"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "label-caps": ["Inter"]
                    },
                    "fontSize": {
                        "h1": ["48px", {
                            "lineHeight": "1.2",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "800"
                        }],
                        "h2": ["32px", {
                            "lineHeight": "1.25",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "700"
                        }],
                        "h3": ["24px", {
                            "lineHeight": "1.3",
                            "fontWeight": "700"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "1.5",
                            "fontWeight": "400"
                        }],
                        "label-caps": ["12px", {
                            "lineHeight": "1",
                            "letterSpacing": "0.1em",
                            "fontWeight": "700"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .skew-x-negative {
            transform: skewX(-12deg);
        }

        .skew-x-positive {
            transform: skewX(12deg);
        }
    </style>
</head>

<body class="bg-background text-on-background font-body-md">
    <!-- TopNavBar -->
    <header
        class="bg-white dark:bg-slate-950 border-b-2 border-slate-100 dark:border-slate-800 shadow-sm sticky top-0 z-50">
        <nav class="flex justify-between items-center w-full px-10 py-4 max-w-full mx-auto">
            <div class="flex items-center gap-12">
                <a class="text-2xl font-black text-green-600 dark:text-green-500 italic" href="#">PITCHPRO</a>
                <div class="hidden md:flex gap-8 items-center">
                    <a class="font-['Lexend'] font-bold text-uppercase tracking-wider text-green-600 dark:text-green-500 border-b-2 border-green-600 pb-1 hover:text-green-500 dark:hover:text-green-400 transition-colors duration-200"
                        href="#">Find a Pitch</a>
                    <a class="font-['Lexend'] font-bold text-uppercase tracking-wider text-slate-700 dark:text-slate-300 hover:text-green-500 dark:hover:text-green-400 transition-colors duration-200"
                        href="#">Tournaments</a>
                    <a class="font-['Lexend'] font-bold text-uppercase tracking-wider text-slate-700 dark:text-slate-300 hover:text-green-500 dark:hover:text-green-400 transition-colors duration-200"
                        href="#">Membership</a>
                    <a class="font-['Lexend'] font-bold text-uppercase tracking-wider text-slate-700 dark:text-slate-300 hover:text-green-500 dark:hover:text-green-400 transition-colors duration-200"
                        href="#">Support</a>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <button
                    class="font-['Lexend'] font-bold text-uppercase tracking-wider text-slate-700 dark:text-slate-300 hover:text-green-500 transition-colors duration-200 px-4 py-2">LOGIN</button>
                <button
                    class="bg-primary text-on-primary font-['Lexend'] font-black px-6 py-2.5 rounded-none skew-x-negative hover:bg-primary-container active:scale-95 transition-all">
                    <span class="inline-block skew-x-positive">BOOK NOW</span>
                </button>
            </div>
        </nav>
    </header>
    <main>
        <!-- Hero Section -->
        <section class="relative h-[870px] overflow-hidden bg-on-background">
            <div class="absolute inset-0">
                <img class="w-full h-full object-cover opacity-60"
                    data-alt="dramatic wide shot of a professional soccer stadium at night with bright floodlights and vibrant green turf under a dark sky"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2OSvjN3oo00k0yKNLVjaiGvXOIMXjtrcnuKuC1bc-eltEwrgkc6_52ZwXrhzY2QSmHbM09R85obqha2EiiMt3JwyAZlo8VjiYAhm-M4j2On0mLKXXvVf1_qlFZh8q202IcMCtEg8r1GdGPYxObYfyLUoq_obHFVoTjVJd8jQfmp6NGrAD7cAtAIp8aTZCDnu8Af3LFMd_ZtewKnLT_PcB6has3SqBSqGcjP2htn7gEx6Rqa32kEC7BO5k3TqYqQrVNDvhIa2Ala0d" />
                <div class="absolute inset-0 bg-gradient-to-r from-on-background via-on-background/60 to-transparent">
                </div>
            </div>
            <div class="relative h-full flex items-center px-10 max-w-full mx-auto">
                <div class="max-w-2xl">
                    <span
                        class="bg-primary text-on-primary px-4 py-1 font-label-caps uppercase tracking-widest mb-6 inline-block skew-x-negative">
                        <span class="inline-block skew-x-positive">Level up your game</span>
                    </span>
                    <h1 class="font-h1 text-h1 text-white uppercase mb-6 leading-none">THE PITCH IS YOURS. <br /><span
                            class="text-primary-fixed">ANYTIME. ANYWHERE.</span></h1>
                    <p class="font-body-lg text-body-lg text-surface-variant mb-10 max-w-lg">Premium 5-a-side and
                        7-a-side pitches engineered for the ultimate urban athlete. Book in seconds, play for hours.</p>
                    <!-- Search Bar Module -->
                    <div class="bg-white p-2 rounded-none flex flex-col md:flex-row gap-2 max-w-xl">
                        <div class="flex-1 flex items-center px-4 border-r border-slate-100">
                            <span class="material-symbols-outlined text-slate-400 mr-2"
                                data-icon="location_on">location_on</span>
                            <input class="w-full border-none focus:ring-0 font-body-md text-on-surface"
                                placeholder="Find near you..." type="text" />
                        </div>
                        <div class="flex-1 flex items-center px-4 border-r border-slate-100">
                            <span class="material-symbols-outlined text-slate-400 mr-2"
                                data-icon="calendar_today">calendar_today</span>
                            <input class="w-full border-none focus:ring-0 font-body-md text-on-surface"
                                placeholder="Select Date" type="text" />
                        </div>
                        <button
                            class="bg-primary text-on-primary px-8 py-4 font-['Lexend'] font-black uppercase hover:bg-primary-container transition-colors">
                            SEARCH
                        </button>
                    </div>
                </div>
            </div>
            <!-- Diagonal decorative element -->
            <div class="absolute bottom-0 right-0 w-1/3 h-24 bg-primary skew-y-3 translate-y-12 translate-x-12"></div>
        </section>
        <!-- Feature Highlights Bento Grid -->
        <section class="py-20 px-10 max-w-full mx-auto bg-surface-bright">
            <div class="text-center mb-16">
                <h2 class="font-h2 text-h2 text-on-background uppercase italic mb-2">WHY PITCHPRO?</h2>
                <div class="w-24 h-1.5 bg-primary mx-auto"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Large Feature Card -->
                <div class="md:col-span-2 relative group overflow-hidden h-[450px] border border-outline-variant">
                    <img class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                        data-alt="dynamic action shot of high-quality artificial turf field being maintained by professional grooming equipment under daylight"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBlpVWyafQWt0LKwMn9lyYabzAto4xJZvvu2q16JAzOMmspICH05Jip3ZgowDlKxBcxpuafDWOxVV3KKsDoWC0bW34VF4To5WCqpNGlFOIfNjp6xKSWhi6JokFIyspRhXMtgCMMwNxKrTXebKdaMHeipbEKJUw2Ptzi9kSaG1_bq6ctb2MQlqHf20s6Y-iMF6F3G04xkCQkTtyv7tXJrG4o7Y8JEaovG-fijRXfLdvCvzGouUXL_ScNZ0bGV-dsG5WvwZ6lrW29etiC" />
                    <div class="absolute inset-0 bg-gradient-to-t from-on-background to-transparent opacity-80"></div>
                    <div class="absolute bottom-0 left-0 p-10">
                        <h3 class="font-h3 text-h3 text-white mb-4 uppercase">Elite FIFA-Standard Turf</h3>
                        <p class="font-body-md text-surface-variant max-w-md">Our synthetic pitches are engineered to
                            reduce injury risk and provide professional-grade ball response in all weather conditions.
                        </p>
                    </div>
                </div>
                <!-- Feature 2 -->
                <div class="bg-white p-10 border border-outline-variant flex flex-col justify-center">
                    <span class="material-symbols-outlined text-primary text-5xl mb-6" data-icon="bolt">bolt</span>
                    <h3 class="font-h3 text-h3 text-on-background mb-4 uppercase">Instant Booking</h3>
                    <p class="font-body-md text-on-surface-variant">Real-time availability tracking across all venues.
                        Secure your slot and invite your teammates in under 30 seconds.</p>
                </div>
                <!-- Feature 3 -->
                <div class="bg-primary p-10 flex flex-col justify-center">
                    <span class="material-symbols-outlined text-on-primary text-5xl mb-6"
                        data-icon="videocam">videocam</span>
                    <h3 class="font-h3 text-h3 text-on-primary mb-4 uppercase">Live Highlights</h3>
                    <p class="font-body-md text-on-primary">Capture your best goals and tackles. Our pitches are
                        equipped with automated camera systems to record your match highlights.</p>
                </div>
                <!-- Feature 4 -->
                <div
                    class="md:col-span-2 bg-on-background p-10 flex flex-col md:flex-row items-center gap-8 border border-outline-variant">
                    <div class="flex-1">
                        <h3 class="font-h3 text-h3 text-white mb-4 uppercase">Urban Night Play</h3>
                        <p class="font-body-md text-surface-variant">Industry-leading LED floodlighting systems that
                            eliminate shadows and bring the stadium atmosphere to your local neighborhood.</p>
                    </div>
                    <div class="w-full md:w-64 h-40 overflow-hidden">
                        <img class="w-full h-full object-cover"
                            data-alt="cinematic close-up of powerful stadium floodlights illuminating a field at dusk with hazy light beams"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBskQVPDZadC1ExDbU7QNwO-Su2ZPep8uza-eBmaOfbON4vVrVV3u0C-VQErpHN-OoF8SB6i6Ve42bfg_wt-TWPSrGX6e2orHr_Sp8EGBYkFfVDlTINfy-yUx4_bMgvzq-P6uCVzJT8EwsiKE7NXu1LRZkUoaPHAAT_zRy0_5WE-sgdHwI77ASslnmnSvVJxJFQ5e91dm4ivJO-x4PeZpNJJSbqHQZ-QkGiJyd_xlv5fGhvnRsNaN7gr5ZLucoe4in13iln-ZPIDaIi" />
                    </div>
                </div>
            </div>
        </section>
        <!-- Location Showcase -->
        <section class="bg-on-background py-20 px-10">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                <div>
                    <h2 class="font-h2 text-h2 text-white uppercase mb-2">FEATURED VENUES</h2>
                    <p class="font-body-lg text-surface-variant">Discover top-rated pitches in your city.</p>
                </div>
                <button
                    class="border-2 border-primary text-primary px-8 py-3 font-['Lexend'] font-bold uppercase tracking-wider hover:bg-primary hover:text-white transition-all">
                    VIEW ALL VENUES
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Pitch Card 1 -->
                <div class="bg-white group cursor-pointer border border-outline-variant overflow-hidden">
                    <div class="h-48 overflow-hidden relative">
                        <img class="w-full h-full object-cover transition-transform group-hover:scale-105"
                            data-alt="high-angle shot of a vibrant blue and green indoor mini-soccer pitch with clear boundary lines"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAu_Sbi92H4vvJ-E-qOzVk4V0GJi7DSH_C7sfGWuETA8WvY2d0XDrmDEGldE6ijDHWmyka9Ad4v5P3qnxFDktj98Hoi00lQht-o3lOQMKx5lu0hEcQ_6TPrzQyloIajTgaeIftQG0uJq7Ap0-_5Sc_FGVLaKBIHd2_nNyWZmI-EtKiNYFa067F7iDfnRtM3eurx1kXDA-fA3VnSbVVzPPvu6MyYbhm4knE9qECYq4AQYLNqG6GaB7S90j2dIiA-N-srKY4Hj-ISsWbp" />
                        <div class="absolute top-4 right-4 bg-primary text-on-primary px-3 py-1 font-label-caps">
                            $45/hr
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-h3 text-h3 text-on-background mb-2">The Downtown Cage</h3>
                        <div class="flex items-center gap-4 text-on-surface-variant font-body-md mb-4">
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm" data-icon="groups">groups</span> 5v5
                            </span>
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm" data-icon="grass">grass</span> 3G Turf
                            </span>
                        </div>
                        <button
                            class="w-full bg-on-background text-white py-3 font-['Lexend'] font-bold uppercase group-hover:bg-primary transition-colors">BOOK
                            SLOT</button>
                    </div>
                </div>
                <!-- Pitch Card 2 -->
                <div class="bg-white group cursor-pointer border border-outline-variant overflow-hidden">
                    <div class="h-48 overflow-hidden relative">
                        <img class="w-full h-full object-cover transition-transform group-hover:scale-105"
                            data-alt="outdoor soccer field at sunrise with morning dew on the grass and long shadows"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAb4TLF5H6c3AJz10kPB_LCFRNODTRtndWW1XRPwNDwzECURev2AfzKzgLAYfJMHpTAC83VrboByuAWrTh-Pv6il1vlTr7E_6BSwL_Y7S6agaEBlZWswxs7ABmo6srLN-mRHPk5vw0X4hShRS6_kPCeEOzGD0kl_uZb48Yv39gQjTqwqvmzsqLwtmirwm4yRSGsPI_rYblR4drn5gpcNI9_ybtIDTjcYq5-48ZpKvO51ptUs0EgIzPmzuT_17xoBsBJg6cFsiN0P7tw" />
                        <div class="absolute top-4 right-4 bg-primary text-on-primary px-3 py-1 font-label-caps">
                            $60/hr
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-h3 text-h3 text-on-background mb-2">Skyline Arena</h3>
                        <div class="flex items-center gap-4 text-on-surface-variant font-body-md mb-4">
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm" data-icon="groups">groups</span> 7v7
                            </span>
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm" data-icon="landscape">landscape</span>
                                Rooftop
                            </span>
                        </div>
                        <button
                            class="w-full bg-on-background text-white py-3 font-['Lexend'] font-bold uppercase group-hover:bg-primary transition-colors">BOOK
                            SLOT</button>
                    </div>
                </div>
                <!-- Pitch Card 3 -->
                <div class="bg-white group cursor-pointer border border-outline-variant overflow-hidden">
                    <div class="h-48 overflow-hidden relative">
                        <img class="w-full h-full object-cover transition-transform group-hover:scale-105"
                            data-alt="perspective view of a row of perfectly manicured mini soccer pitches separated by black fencing"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCmkSZcve_l7vrYPxTuEgw4y560gRjfpIbFvFfHYjuTub9fCohS3z0WtazrS53A0bMYx-h7wPo0ot4bj-cEHy-XgXM5Ml2SDH-sS1a3S-Chrk16Zuz2NZk2rT-G4gvl0jFnn_QQXOMaMmwN-t_Dhw-Fc4_iFiIp_GxKoUoWSZCoIL_aTjIgy3gXv9LYtNgA5oQhjKG_DLP5iqgd7eVLUkmxJLMknR4-74nvzQNryLTBp1mybyA38totl1zHXgsz4pRZVFQIxOrnThYN" />
                        <div class="absolute top-4 right-4 bg-primary text-on-primary px-3 py-1 font-label-caps">
                            $40/hr
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-h3 text-h3 text-on-background mb-2">The Industrial Park</h3>
                        <div class="flex items-center gap-4 text-on-surface-variant font-body-md mb-4">
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm" data-icon="groups">groups</span> 5v5
                            </span>
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm" data-icon="rainy">rainy</span>
                                All-Weather
                            </span>
                        </div>
                        <button
                            class="w-full bg-on-background text-white py-3 font-['Lexend'] font-bold uppercase group-hover:bg-primary transition-colors">BOOK
                            SLOT</button>
                    </div>
                </div>
                <!-- Pitch Card 4 -->
                <div class="bg-white group cursor-pointer border border-outline-variant overflow-hidden">
                    <div class="h-48 overflow-hidden relative">
                        <img class="w-full h-full object-cover transition-transform group-hover:scale-105"
                            data-alt="luxury indoor sports facility with professional lighting and spectator seating around a mini soccer court"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAhCpPLS_tV0KDj4xm9jfzAjlP3K6NNHfJh8nurpMBKpp4MdIF-Ezio9mqcMNju3EksqTC1fiYRaVzqMixyHGjEn8kKGhu7H7DM1DDQZkXJPvEnR83qLBpY2q8twL2qZU45CoL17DPX8uNh41wyQvPqYpoPE_CycrVbeCrvaTDVNpAKOLwSs3yG4X9BOIceM1p98mJwGGSKZUBv8tBgCmZnUju295q8VvUTg3N9o69WSft1hu2SHrt_qSKM_0P7KwL4j-ocxbnxlbmB" />
                        <div class="absolute top-4 right-4 bg-primary text-on-primary px-3 py-1 font-label-caps">
                            $75/hr
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-h3 text-h3 text-on-background mb-2">Grand Stand HQ</h3>
                        <div class="flex items-center gap-4 text-on-surface-variant font-body-md mb-4">
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm" data-icon="groups">groups</span> 8v8
                            </span>
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm" data-icon="star">star</span> Pro-Vibe
                            </span>
                        </div>
                        <button
                            class="w-full bg-on-background text-white py-3 font-['Lexend'] font-bold uppercase group-hover:bg-primary transition-colors">BOOK
                            SLOT</button>
                    </div>
                </div>
            </div>
        </section>
        <!-- Membership CTA -->
        <section class="py-24 px-10 bg-primary overflow-hidden relative">
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <div
                    class="absolute top-0 right-0 w-full h-full bg-[radial-gradient(circle_at_80%_20%,_#ffffff_0%,_transparent_60%)]">
                </div>
            </div>
            <div class="relative z-10 max-w-4xl mx-auto text-center">
                <h2 class="font-h1 text-h1 text-on-primary-container mb-6 uppercase italic">JOIN THE LEAGUE</h2>
                <p class="font-body-lg text-on-primary-container mb-10 max-w-2xl mx-auto opacity-90">Unlock exclusive
                    pitch rates, priority booking, and organized tournament entry with our PitchPro Elite membership.
                    For those who live for the game.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <button
                        class="bg-on-background text-white px-12 py-5 font-['Lexend'] font-black uppercase text-xl skew-x-negative hover:bg-slate-800 transition-all">
                        <span class="inline-block skew-x-positive">GO PRO NOW</span>
                    </button>
                    <button
                        class="border-4 border-on-primary-container text-on-primary-container px-12 py-5 font-['Lexend'] font-black uppercase text-xl skew-x-negative hover:bg-on-primary-container hover:text-white transition-all">
                        <span class="inline-block skew-x-positive">LEARN MORE</span>
                    </button>
                </div>
            </div>
        </section>
    </main>
    <!-- Footer -->
    <footer class="bg-slate-900 dark:bg-black w-full py-12 px-10 border-t border-slate-800">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6 max-w-full mx-auto">
            <div class="flex flex-col items-center md:items-start gap-2">
                <span class="text-lg font-black text-white">PITCHPRO</span>
                <p class="font-['Lexend'] text-sm tracking-tight text-slate-400">© 2024 PITCHPRO SOCCER. ENGINEERED FOR
                    ATHLETES.</p>
            </div>
            <div class="flex flex-wrap justify-center gap-8">
                <a class="font-['Lexend'] text-sm tracking-tight text-slate-400 hover:text-white transition-colors"
                    href="#">Terms of Play</a>
                <a class="font-['Lexend'] text-sm tracking-tight text-slate-400 hover:text-white transition-colors"
                    href="#">Privacy Policy</a>
                <a class="font-['Lexend'] text-sm tracking-tight text-slate-400 hover:text-white transition-colors"
                    href="#">Partner with Us</a>
                <a class="font-['Lexend'] text-sm tracking-tight text-slate-400 hover:text-white transition-colors"
                    href="#">Contact Support</a>
            </div>
            <div class="flex gap-4">
                <a class="w-10 h-10 rounded-full border border-slate-700 flex items-center justify-center text-slate-400 hover:border-green-500 hover:text-green-500 transition-all"
                    href="#">
                    <span class="material-symbols-outlined" data-icon="sports_soccer">sports_soccer</span>
                </a>
                <a class="w-10 h-10 rounded-full border border-slate-700 flex items-center justify-center text-slate-400 hover:border-green-500 hover:text-green-500 transition-all"
                    href="#">
                    <span class="material-symbols-outlined" data-icon="emoji_events">emoji_events</span>
                </a>
                <a class="w-10 h-10 rounded-full border border-slate-700 flex items-center justify-center text-slate-400 hover:border-green-500 hover:text-green-500 transition-all"
                    href="#">
                    <span class="material-symbols-outlined" data-icon="share">share</span>
                </a>
            </div>
        </div>
    </footer>
    <!-- FAB for quick booking -->
    <div class="fixed bottom-10 right-10 z-40 hidden md:block">
        <button
            class="bg-primary-container text-on-primary-container p-5 rounded-full shadow-2xl flex items-center gap-3 font-['Lexend'] font-black uppercase hover:scale-110 active:scale-95 transition-all">
            <span class="material-symbols-outlined" data-icon="add">add</span>
            BOOK A WALK
        </button>
    </div>
</body>

</html>
