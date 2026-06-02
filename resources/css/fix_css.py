
import sys

filepath = r'c:\Users\natas\Downloads\scaffolding-website1\scaffolding-website\resources\css\app.css'

with open(filepath, 'r', encoding='utf-8') as f:
    lines = f.readlines()

# Find line 2517 (1-indexed is index 2516)
start_idx = 2516 

new_css = """/* 5. DARK MODE THEME */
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

# Replace from start_idx to end of file
new_lines = lines[:start_idx] + [new_css]

with open(filepath, 'w', encoding='utf-8') as f:
    f.writelines(new_lines)

print("Successfully fixed app.css")
