<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&amp;family=Work+Sans:wght@300;400;500;600;700&amp;display=swap"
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
                        "tertiary": "#434ca5",
                        "on-secondary-fixed-variant": "#723600",
                        "on-error-container": "#93000a",
                        "tertiary-container": "#5c65c0",
                        "surface-bright": "#f9f9f9",
                        "surface-tint": "#1b6d24",
                        "secondary-container": "#fc820c",
                        "on-tertiary-fixed-variant": "#343d96",
                        "secondary-fixed": "#ffdcc6",
                        "primary": "#0d631b",
                        "background": "#f9f9f9",
                        "surface-dim": "#dadada",
                        "inverse-primary": "#88d982",
                        "surface": "#f9f9f9",
                        "primary-container": "#2e7d32",
                        "on-secondary-fixed": "#311300",
                        "inverse-surface": "#2f3131",
                        "primary-fixed": "#a3f69c",
                        "on-tertiary-container": "#f1efff",
                        "on-surface-variant": "#40493d",
                        "on-secondary": "#ffffff",
                        "tertiary-fixed-dim": "#bdc2ff",
                        "on-tertiary-fixed": "#000767",
                        "on-error": "#ffffff",
                        "on-surface": "#1a1c1c",
                        "surface-container-lowest": "#ffffff",
                        "on-background": "#1a1c1c",
                        "surface-variant": "#e2e2e2",
                        "on-primary-container": "#cbffc2",
                        "on-tertiary": "#ffffff",
                        "outline-variant": "#bfcaba",
                        "outline": "#707a6c",
                        "surface-container": "#eeeeee",
                        "inverse-on-surface": "#f1f1f1",
                        "tertiary-fixed": "#e0e0ff",
                        "primary-fixed-dim": "#88d982",
                        "error-container": "#ffdad6",
                        "on-secondary-container": "#5e2c00",
                        "secondary-fixed-dim": "#ffb786",
                        "secondary": "#964900",
                        "error": "#ba1a1a",
                        "on-primary-fixed-variant": "#005312",
                        "on-primary": "#ffffff",
                        "surface-container-highest": "#e2e2e2",
                        "surface-container-low": "#f3f3f3",
                        "on-primary-fixed": "#002204",
                        "surface-container-high": "#e8e8e8"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "stack-sm": "12px",
                        "margin-desktop": "32px",
                        "gutter": "24px",
                        "base": "8px",
                        "stack-md": "24px",
                        "margin-mobile": "16px",
                        "stack-lg": "48px",
                        "container-max": "1240px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Lexend"],
                        "body-lg": ["Work Sans"],
                        "label-bold": ["Work Sans"],
                        "headline-xl": ["Lexend"],
                        "headline-md": ["Lexend"],
                        "body-md": ["Work Sans"],
                        "caption": ["Work Sans"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "fontWeight": "700"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "label-bold": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "600"
                        }],
                        "headline-xl": ["40px", {
                            "lineHeight": "48px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "caption": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "400"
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

        body {
            background-color: #f9f9f9;
        }
    </style>
</head>

<body class="font-body-md text-on-surface">
    <!-- Sidebar Navigation -->
    <nav
        class="fixed left-0 top-0 h-full flex flex-col py-6 px-4 z-40 bg-slate-900 dark:bg-black h-screen w-64 rounded-none border-r border-slate-800 shadow-2xl font-lexend text-sm">
        <div class="mb-8 px-4">
            <h1 class="text-lg font-bold text-white tracking-widest uppercase">Admin Portal</h1>
            <p class="text-slate-400 text-xs mt-1">PitchPerfect HQ</p>
        </div>
        <div class="flex-1 flex flex-col gap-2">
            <!-- Dashboard Active -->
            <a class="bg-green-700 text-white rounded-lg px-4 py-3 flex items-center gap-3 shadow-lg shadow-green-900/20 active:bg-green-800 scale-[0.98] transition-all duration-150"
                href="#">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a class="text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg px-4 py-3 flex items-center gap-3 transition-all duration-150"
                href="#">
                <span class="material-symbols-outlined" data-icon="event_available">event_available</span>
                <span>Bookings</span>
            </a>
            <a class="text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg px-4 py-3 flex items-center gap-3 transition-all duration-150"
                href="#">
                <span class="material-symbols-outlined" data-icon="sports_soccer">sports_soccer</span>
                <span>Pitches</span>
            </a>
            <a class="text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg px-4 py-3 flex items-center gap-3 transition-all duration-150"
                href="#">
                <span class="material-symbols-outlined" data-icon="leaderboard">leaderboard</span>
                <span>Analytics</span>
            </a>
            <a class="text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg px-4 py-3 flex items-center gap-3 transition-all duration-150"
                href="#">
                <span class="material-symbols-outlined" data-icon="group">group</span>
                <span>Customers</span>
            </a>
            <a class="text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg px-4 py-3 flex items-center gap-3 transition-all duration-150"
                href="#">
                <span class="material-symbols-outlined" data-icon="settings">settings</span>
                <span>Settings</span>
            </a>
        </div>
        <button
            class="mt-4 bg-secondary-container text-on-secondary-container font-label-bold py-3 px-4 rounded-xl flex items-center justify-center gap-2 mb-8 hover:scale-105 transition-transform">
            <span class="material-symbols-outlined">add_circle</span>
            <span>Add New Pitch</span>
        </button>
        <div class="border-t border-slate-800 pt-4 flex flex-col gap-2">
            <a class="text-slate-400 hover:text-white px-4 py-2 flex items-center gap-3 transition-all duration-150"
                href="#">
                <span class="material-symbols-outlined" data-icon="help">help</span>
                <span>Support</span>
            </a>
            <a class="text-slate-400 hover:text-white px-4 py-2 flex items-center gap-3 transition-all duration-150"
                href="#">
                <span class="material-symbols-outlined" data-icon="logout">logout</span>
                <span>Logout</span>
            </a>
        </div>
    </nav>
    <!-- Main Content Wrapper -->
    <main class="ml-64 min-h-screen p-stack-md lg:p-margin-desktop">
        <!-- Header -->
        <header class="flex flex-col md:flex-row md:items-center justify-between mb-stack-lg gap-gutter">
            <div>
                <h2 class="font-headline-xl text-on-surface">Operations Dashboard</h2>
                <p class="font-body-md text-on-surface-variant">Real-time status of your facility</p>
            </div>
            <div
                class="flex items-center gap-stack-sm bg-surface-container-low p-2 rounded-xl shadow-sm border border-outline-variant">
                <button class="p-2 hover:bg-surface-variant rounded-lg transition-colors">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <div class="flex items-center gap-2 px-4">
                    <span class="material-symbols-outlined text-primary">calendar_today</span>
                    <span class="font-label-bold">Tuesday, Oct 24, 2024</span>
                </div>
                <button class="p-2 hover:bg-surface-variant rounded-lg transition-colors">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>
        </header>
        <!-- Bento Grid Metrics -->
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter mb-stack-lg">
            <!-- Today's Bookings -->
            <div class="bg-surface-container-lowest p-stack-md rounded-xl shadow-sm border border-outline-variant">
                <div class="flex justify-between items-start mb-2">
                    <div class="p-2 bg-primary-container/10 rounded-lg text-primary">
                        <span class="material-symbols-outlined">event_note</span>
                    </div>
                    <span
                        class="text-primary font-label-bold flex items-center gap-1 text-sm bg-primary-fixed/30 px-2 py-0.5 rounded-full">
                        +12% <span class="material-symbols-outlined text-sm">trending_up</span>
                    </span>
                </div>
                <p class="font-caption text-on-surface-variant uppercase tracking-wider mb-1">Today's Bookings</p>
                <h3 class="font-headline-lg text-on-surface">42</h3>
            </div>
            <!-- Pending Payments -->
            <div class="bg-surface-container-lowest p-stack-md rounded-xl shadow-sm border border-outline-variant">
                <div class="flex justify-between items-start mb-2">
                    <div class="p-2 bg-secondary-container/10 rounded-lg text-secondary">
                        <span class="material-symbols-outlined">payments</span>
                    </div>
                    <span
                        class="text-error font-label-bold flex items-center gap-1 text-sm bg-error-container/30 px-2 py-0.5 rounded-full">
                        +5 <span class="material-symbols-outlined text-sm">priority_high</span>
                    </span>
                </div>
                <p class="font-caption text-on-surface-variant uppercase tracking-wider mb-1">Pending Payments</p>
                <h3 class="font-headline-lg text-on-surface">8</h3>
            </div>
            <!-- Occupancy Rate -->
            <div class="bg-surface-container-lowest p-stack-md rounded-xl shadow-sm border border-outline-variant">
                <div class="flex justify-between items-start mb-2">
                    <div class="p-2 bg-tertiary-container/10 rounded-lg text-tertiary">
                        <span class="material-symbols-outlined">analytics</span>
                    </div>
                    <span
                        class="text-primary font-label-bold flex items-center gap-1 text-sm bg-primary-fixed/30 px-2 py-0.5 rounded-full">
                        Peak <span class="material-symbols-outlined text-sm">stars</span>
                    </span>
                </div>
                <p class="font-caption text-on-surface-variant uppercase tracking-wider mb-1">Occupancy Rate</p>
                <h3 class="font-headline-lg text-on-surface">88%</h3>
            </div>
            <!-- Daily Revenue -->
            <div class="bg-surface-container-lowest p-stack-md rounded-xl shadow-sm border border-outline-variant">
                <div class="flex justify-between items-start mb-2">
                    <div class="p-2 bg-primary-container/10 rounded-lg text-primary">
                        <span class="material-symbols-outlined">account_balance_wallet</span>
                    </div>
                    <span
                        class="text-primary font-label-bold flex items-center gap-1 text-sm bg-primary-fixed/30 px-2 py-0.5 rounded-full">
                        +Rp 2.4M <span class="material-symbols-outlined text-sm">trending_up</span>
                    </span>
                </div>
                <p class="font-caption text-on-surface-variant uppercase tracking-wider mb-1">Daily Revenue</p>
                <h3 class="font-headline-lg text-on-surface">Rp 14.2M</h3>
            </div>
        </section>
        <!-- Main Dashboard Area (Asymmetric Grid) -->
        <div class="grid grid-cols-12 gap-gutter">
            <!-- Schedule Timeline (8 Columns) -->
            <section
                class="col-span-12 lg:col-span-8 bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                <div
                    class="p-stack-md border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                    <h4 class="font-headline-md text-on-surface">Schedule Timeline</h4>
                    <div class="flex gap-2">
                        <button
                            class="bg-primary text-on-primary font-label-bold px-4 py-2 rounded-lg text-sm flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">filter_list</span>
                            Filter Fields
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-surface-container text-left">
                                <th
                                    class="p-4 font-label-bold text-on-surface-variant border-b border-outline-variant">
                                    Time Slot</th>
                                <th
                                    class="p-4 font-label-bold text-on-surface-variant border-b border-outline-variant">
                                    Pitch</th>
                                <th
                                    class="p-4 font-label-bold text-on-surface-variant border-b border-outline-variant">
                                    Client</th>
                                <th
                                    class="p-4 font-label-bold text-on-surface-variant border-b border-outline-variant">
                                    Status</th>
                                <th
                                    class="p-4 font-label-bold text-on-surface-variant border-b border-outline-variant text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="p-4 font-label-bold text-primary">16:00 - 17:00</td>
                                <td class="p-4">Arena 1 (A)</td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center font-bold text-xs">
                                            BK</div>
                                        <div>
                                            <p class="text-sm font-label-bold">Bambang Kusuma</p>
                                            <p class="text-xs text-on-surface-variant">+62 812-3456-7890</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span
                                        class="bg-primary-container text-on-primary-container px-3 py-1 rounded-full text-xs font-bold uppercase tracking-tight">Paid</span>
                                </td>
                                <td class="p-4 text-right">
                                    <button
                                        class="p-2 hover:bg-outline-variant rounded-full text-on-surface-variant"><span
                                            class="material-symbols-outlined">more_vert</span></button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="p-4 font-label-bold text-primary">17:00 - 18:00</td>
                                <td class="p-4">Arena 1 (A)</td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold text-xs">
                                            AS</div>
                                        <div>
                                            <p class="text-sm font-label-bold">Andi Saputra</p>
                                            <p class="text-xs text-on-surface-variant">+62 813-9876-5432</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span
                                        class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-xs font-bold uppercase tracking-tight">Pending</span>
                                </td>
                                <td class="p-4 text-right">
                                    <button
                                        class="p-2 hover:bg-outline-variant rounded-full text-on-surface-variant"><span
                                            class="material-symbols-outlined">more_vert</span></button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="p-4 font-label-bold text-primary">17:30 - 18:30</td>
                                <td class="p-4">Main Stadium</td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-xs">
                                            FC</div>
                                        <div>
                                            <p class="text-sm font-label-bold">Garuda FC Training</p>
                                            <p class="text-xs text-on-surface-variant">+62 855-1212-3434</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span
                                        class="bg-primary-container text-on-primary-container px-3 py-1 rounded-full text-xs font-bold uppercase tracking-tight">Paid</span>
                                </td>
                                <td class="p-4 text-right">
                                    <button
                                        class="p-2 hover:bg-outline-variant rounded-full text-on-surface-variant"><span
                                            class="material-symbols-outlined">more_vert</span></button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="p-4 font-label-bold text-primary">19:00 - 20:00</td>
                                <td class="p-4">Arena 2 (B)</td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center font-bold text-xs">
                                            RP</div>
                                        <div>
                                            <p class="text-sm font-label-bold">Rizky Perdana</p>
                                            <p class="text-xs text-on-surface-variant">+62 811-4433-2211</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span
                                        class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-xs font-bold uppercase tracking-tight">Pending</span>
                                </td>
                                <td class="p-4 text-right">
                                    <button
                                        class="p-2 hover:bg-outline-variant rounded-full text-on-surface-variant"><span
                                            class="material-symbols-outlined">more_vert</span></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 bg-surface-container-low text-center">
                    <button class="text-primary font-label-bold hover:underline">View All Schedule (24 More)</button>
                </div>
            </section>
            <!-- Sidebar Column (4 Columns) -->
            <aside class="col-span-12 lg:col-span-4 flex flex-col gap-gutter">
                <!-- Quick Availability Toggle -->
                <div class="bg-surface-container-lowest p-stack-md rounded-xl shadow-sm border border-outline-variant">
                    <h4 class="font-headline-md text-on-surface mb-stack-sm">Field Availability</h4>
                    <div class="space-y-3">
                        <div
                            class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg border border-outline-variant">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">sports_soccer</span>
                                <div>
                                    <p class="font-label-bold text-sm">Arena 1 (A)</p>
                                    <p class="text-xs text-primary">Operational</p>
                                </div>
                            </div>
                            <div class="relative inline-flex items-center cursor-pointer">
                                <input checked="" class="sr-only peer" type="checkbox" />
                                <div
                                    class="w-11 h-6 bg-surface-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                </div>
                            </div>
                        </div>
                        <div
                            class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg border border-outline-variant">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">sports_soccer</span>
                                <div>
                                    <p class="font-label-bold text-sm">Arena 2 (B)</p>
                                    <p class="text-xs text-primary">Operational</p>
                                </div>
                            </div>
                            <div class="relative inline-flex items-center cursor-pointer">
                                <input checked="" class="sr-only peer" type="checkbox" />
                                <div
                                    class="w-11 h-6 bg-surface-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                </div>
                            </div>
                        </div>
                        <div
                            class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg border border-outline-variant">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-on-surface-variant">construction</span>
                                <div>
                                    <p class="font-label-bold text-sm">Main Stadium</p>
                                    <p class="text-xs text-on-surface-variant">Maintenance Mode</p>
                                </div>
                            </div>
                            <div class="relative inline-flex items-center cursor-pointer">
                                <input class="sr-only peer" type="checkbox" />
                                <div
                                    class="w-11 h-6 bg-surface-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- System Notifications Card -->
                <div
                    class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                    <div class="bg-tertiary text-on-tertiary p-4 flex items-center justify-between">
                        <h4 class="font-headline-md">System Alerts</h4>
                        <span class="material-symbols-outlined">notifications_active</span>
                    </div>
                    <div class="p-stack-md space-y-stack-sm">
                        <div class="flex gap-3 pb-3 border-b border-outline-variant">
                            <div class="p-1.5 bg-error-container text-error rounded h-fit">
                                <span class="material-symbols-outlined text-lg">warning</span>
                            </div>
                            <div>
                                <p class="text-sm font-label-bold">Lighting Issue - Arena 2</p>
                                <p class="text-xs text-on-surface-variant">Reported by staff at 15:45. Replacement
                                    needed.</p>
                                <button class="mt-2 text-xs font-bold text-primary uppercase">Assign Task</button>
                            </div>
                        </div>
                        <div class="flex gap-3 pb-3 border-b border-outline-variant">
                            <div class="p-1.5 bg-primary-container/10 text-primary rounded h-fit">
                                <span class="material-symbols-outlined text-lg">payments</span>
                            </div>
                            <div>
                                <p class="text-sm font-label-bold">New Partner Request</p>
                                <p class="text-xs text-on-surface-variant">Lokal Soccer League wants to book season
                                    block.</p>
                                <button class="mt-2 text-xs font-bold text-primary uppercase">Review Request</button>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="p-1.5 bg-tertiary-fixed text-on-tertiary-fixed rounded h-fit">
                                <span class="material-symbols-outlined text-lg">update</span>
                            </div>
                            <div>
                                <p class="text-sm font-label-bold">System Maintenance</p>
                                <p class="text-xs text-on-surface-variant">Tonight at 01:00 AM for database
                                    optimization.</p>
                            </div>
                        </div>
                    </div>
                    <button
                        class="w-full py-3 bg-surface-container text-on-surface-variant font-label-bold text-sm border-t border-outline-variant hover:bg-surface-variant transition-colors">
                        Clear All Notifications
                    </button>
                </div>
                <!-- Ad/Promo Card -->
                <div class="relative bg-primary-container rounded-xl overflow-hidden aspect-video shadow-md">
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/90 to-transparent z-10"></div>
                    <img class="w-full h-full object-cover"
                        data-alt="dynamic action shot of soccer players in a modern indoor arena with professional turf and bright LED lighting"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAbZdnp9_Kv2V7VVsoTP0Kcz4kK8iIFIIJas0AmYBRA2Iuh8aMkHVhNsbDWcBZlZeudvAPnqzGyHf0LdrwahfvS2bCujgAC6jIAbqsPJO8DOb744w3-fcLaYhHVtny0FiPLEwHmL6E5AWNeclJ5jAFvGS1830ad88XdUMD0uKe7Nuz4g_8MVKD1hlRMRJwvopUyKCcenRDgPqVZHRmZ0FAE8zOVxzgceYW5lYT3UmTBFlZrW8XlT3E6F8HqB-lztdKOvST2fcjWtA1D" />
                    <div class="absolute bottom-4 left-4 z-20">
                        <p class="text-on-primary-container font-headline-md">Expand Your Reach</p>
                        <p class="text-on-primary-container/80 text-sm">List your tournaments on the mobile app today.
                        </p>
                        <button
                            class="mt-2 bg-on-primary-container text-primary-container font-label-bold px-4 py-1.5 rounded-lg text-xs">Learn
                            More</button>
                    </div>
                </div>
            </aside>
        </div>
        <!-- Footer (from JSON structure) -->
        <footer class="mt-stack-lg pt-12 pb-12 border-t border-slate-200 dark:border-slate-800">
            <div
                class="max-w-[1240px] mx-auto flex flex-col md:flex-row justify-between items-center gap-6 font-lexend text-sm">
                <div class="text-xl font-bold text-slate-800 dark:text-slate-200">PitchPerfect</div>
                <div class="flex flex-wrap justify-center gap-6 text-slate-500 dark:text-slate-400">
                    <a class="hover:text-orange-500 underline underline-offset-4 transition-all duration-300"
                        href="#">Privacy Policy</a>
                    <a class="hover:text-orange-500 underline underline-offset-4 transition-all duration-300"
                        href="#">Terms of Service</a>
                    <a class="hover:text-orange-500 underline underline-offset-4 transition-all duration-300"
                        href="#">Partner Program</a>
                    <a class="hover:text-orange-500 underline underline-offset-4 transition-all duration-300"
                        href="#">Contact Support</a>
                </div>
                <p class="text-slate-500 dark:text-slate-400 text-center">© 2024 PitchPerfect. Professional Minisoccer
                    Management.</p>
            </div>
        </footer>
    </main>
    <!-- FAB (Suppressed based on context: Admin Dashboard is a primary portal, not a transaction screen, but let's maintain it for "Quick Add" as per common dashboard UX) -->
    <button
        class="fixed bottom-8 right-8 w-14 h-14 bg-secondary-container text-on-secondary-container rounded-full shadow-2xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all z-50">
        <span class="material-symbols-outlined text-3xl">add</span>
    </button>
</body>

</html>
