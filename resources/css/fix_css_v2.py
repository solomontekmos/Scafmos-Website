
import os

filepath = r'c:\Users\natas\Downloads\scaffolding-website1\scaffolding-website\resources\css\app.css'

with open(filepath, 'r', encoding='utf-8') as f:
    content = f.read()

# Find the start of the advanced UI section or use the line index
# I'll just find the first occurrence of "ADVANCED PREMIUM UI SYSTEM" and replace everything from there
marker = "/* ========================================="
if marker in content:
    parts = content.split(marker)
    base_content = parts[0]
else:
    # Failsafe: keep everything up to line 2405 approx
    lines = content.splitlines()
    base_content = "\n".join(lines[:2405]) + "\n"

new_css = """/* =========================================
   ADVANCED PREMIUM UI SYSTEM
   ========================================= */

/* 1. CUSTOM PREMIUM SCROLLBAR */
::-webkit-scrollbar {
    width: 10px;
    height: 10px;
}

::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.03);
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, var(--accent), #ff8c4a);
    border-radius: 10px;
    border: 3px solid #f6f1eb;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--accent-dark);
}

/* 2. SKELETON LOADING SHIMMER */
.skeleton {
    background: #e2e8f0;
    background: linear-gradient(90deg, #f0f0f0 25%, #f8f8f8 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: skeleton-shimmer 1.5s infinite;
    border-radius: 4px;
    display: block;
}

@keyframes skeleton-shimmer {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* 3. INTERACTIVE CURSOR */
.custom-cursor {
    width: 10px;
    height: 10px;
    background: var(--accent);
    border-radius: 50%;
    position: fixed;
    top: 0;
    left: 0;
    pointer-events: none;
    z-index: 10000;
    transition: transform 0.1s ease-out, width 0.3s ease, height 0.3s ease, background 0.3s ease, opacity 0.3s ease;
    transform: translate(-50%, -50%);
}

.custom-cursor-follower {
    width: 40px;
    height: 40px;
    border: 1px solid var(--accent);
    border-radius: 50%;
    position: fixed;
    top: 0;
    left: 0;
    pointer-events: none;
    z-index: 9999;
    transition: transform 0.15s ease-out, width 0.3s ease, height 0.3s ease, border 0.3s ease;
    transform: translate(-50%, -50%);
}

/* Cursor States */
.cursor-hover .custom-cursor {
    width: 60px;
    height: 60px;
    background: rgba(244, 122, 44, 0.1);
    backdrop-filter: blur(4px);
}

.cursor-hover .custom-cursor-follower {
    width: 80px;
    height: 80px;
    border-color: rgba(244, 122, 44, 0.5);
    border-width: 2px;
}

/* 4. LIQUID PAGE TRANSITION */
.page-transition-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--primary);
    z-index: 10001;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.4s ease, transform 0.6s cubic-bezier(0.77, 0, 0.175, 1);
}

.page-transition-overlay.active {
    opacity: 1;
    pointer-events: all;
}

.loader-logo {
    width: 140px;
    height: auto;
    filter: brightness(0) invert(1);
}

/* 5. DARK MODE THEME */
[data-theme="dark"] {
    --section-light: #0b0f1a;
    --section-white: #111827;
    --text-dark: #f9fafb;
    --muted: #9ca3af;
    --glass-bg: rgba(17, 24, 39, 0.75);
    --glass-border: rgba(255, 255, 255, 0.1);
    --border: rgba(255, 255, 255, 0.08);
}

[data-theme="dark"] .site-header {
    background: rgba(11, 15, 26, 0.7) !important;
}

[data-theme="dark"] .main-nav a {
    color: #e5e7eb !important;
}

/* THEME TOGGLE BUTTON */
.theme-toggle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: var(--accent);
    font-size: 18px;
    transition: all 0.3s ease;
    position: relative;
    z-index: 10002;
    margin-left: 15px;
}

.theme-toggle:hover {
    background: var(--accent);
    color: #fff;
    transform: scale(1.1);
}

[data-theme="dark"] .theme-toggle i::before {
    content: "\\f185"; /* Sun icon for dark mode */
    font-family: "Font Awesome 6 Free";
    font-weight: 900;
}

/* DARK MODE LOGIC ADJUSTMENTS */
[data-theme="dark"] .logo img {
    filter: brightness(0) invert(1);
    opacity: 0.95;
}
"""

with open(filepath, 'w', encoding='utf-8') as f:
    f.write(base_content + new_css)

print("Successfully fixed app.css")
