---
name: Campus Survival Simulator
colors:
    surface: "#f9f9f9"
    surface-dim: "#dadada"
    surface-bright: "#f9f9f9"
    surface-container-lowest: "#ffffff"
    surface-container-low: "#f3f3f3"
    surface-container: "#eeeeee"
    surface-container-high: "#e8e8e8"
    surface-container-highest: "#e2e2e2"
    on-surface: "#1a1c1c"
    on-surface-variant: "#40484d"
    inverse-surface: "#2f3131"
    inverse-on-surface: "#f1f1f1"
    outline: "#70787d"
    outline-variant: "#c0c8cd"
    surface-tint: "#236580"
    primary: "#00475e"
    on-primary: "#ffffff"
    primary-container: "#1a5f7a"
    on-primary-container: "#9bd7f7"
    inverse-primary: "#92cfee"
    secondary: "#765a00"
    on-secondary: "#ffffff"
    secondary-container: "#fdc82e"
    on-secondary-container: "#6e5400"
    tertiary: "#004a41"
    on-tertiary: "#ffffff"
    tertiary-container: "#006458"
    on-tertiary-container: "#83e0ce"
    error: "#ba1a1a"
    on-error: "#ffffff"
    error-container: "#ffdad6"
    on-error-container: "#93000a"
    primary-fixed: "#c0e8ff"
    primary-fixed-dim: "#92cfee"
    on-primary-fixed: "#001e2b"
    on-primary-fixed-variant: "#004d66"
    secondary-fixed: "#ffdf96"
    secondary-fixed-dim: "#f3bf24"
    on-secondary-fixed: "#251a00"
    on-secondary-fixed-variant: "#594400"
    tertiary-fixed: "#97f3e2"
    tertiary-fixed-dim: "#7ad7c6"
    on-tertiary-fixed: "#00201b"
    on-tertiary-fixed-variant: "#005047"
    background: "#f9f9f9"
    on-background: "#1a1c1c"
    surface-variant: "#e2e2e2"
typography:
    display-lg:
        fontFamily: Domine
        fontSize: 48px
        fontWeight: "700"
        lineHeight: 56px
        letterSpacing: -0.02em
    display-lg-mobile:
        fontFamily: Domine
        fontSize: 32px
        fontWeight: "700"
        lineHeight: 40px
    headline-md:
        fontFamily: Domine
        fontSize: 24px
        fontWeight: "700"
        lineHeight: 32px
    body-lg:
        fontFamily: Inter
        fontSize: 18px
        fontWeight: "400"
        lineHeight: 28px
    body-md:
        fontFamily: Inter
        fontSize: 16px
        fontWeight: "400"
        lineHeight: 24px
    label-sm:
        fontFamily: JetBrains Mono
        fontSize: 12px
        fontWeight: "500"
        lineHeight: 16px
        letterSpacing: 0.05em
rounded:
    sm: 0.25rem
    DEFAULT: 0.5rem
    md: 0.75rem
    lg: 1rem
    xl: 1.5rem
    full: 9999px
spacing:
    unit: 8px
    gutter: 24px
    margin-mobile: 16px
    margin-desktop: 64px
    max-width: 1280px
---

## Brand & Style

This design system captures the high-stakes, high-energy atmosphere of university life. It blends **Academic Professionalism** with **Playful Survivalism**, creating a "Tactile Campus" aesthetic. The goal is to make the player feel like they are managing a frantic schedule using the tools of a modern student: notebooks, digital tablets, and coffee-stained planners.

The style is a mix of **Modern Corporate** (for reliability and structure) and **Tactile/Skeuomorphic** elements (for game-like feedback). UI elements should feel like physical objects resting on a dorm desk. We use subtle paper textures, notebook-bound borders, and high-contrast accents to simulate the urgency of academic deadlines and the reward of Campus achievement.

## Colors

The palette is rooted in traditional university branding but amplified for gaming clarity.

- **University Blue (#1A5F7A):** Used for primary navigation, headers, and "Official" university actions. It conveys authority and stability.
- **Scholarly Gold (#F2BE22):** Used for rewards, leveling up, and highlighting "Legendary" items or high-tier achievements.
- **Success Green (#00796B):** Specifically reserved for GPA increases, health restoration, and passing grades.
- **Warning Red (#D21312):** Used for critical alerts, low energy, and the dreaded "Burnout" state.
- **Soft Paper White (#F9F9F9):** The primary background color, intended to mimic the surface of a fresh sheet of paper or a clean digital note-taking app.

## Typography

The typography system balances the weight of a textbook with the efficiency of a digital interface.

- **Headlines:** We use **Domine** (a sturdy, academic slab-serif) to represent "University Authority." It is used for course titles, major milestones, and chapter headings.
- **Body:** **Inter** provides maximum readability for item descriptions, quest logs, and dialogue trees.
- **Technical/Labels:** **JetBrains Mono** is used for "Survival Stats" (time remaining, GPA percentage, caffeine levels) to give a precise, digital-watch or calculator feel.

## Layout & Spacing

The layout follows a **Hybrid Fluid Grid**. While the core interface stretches to fit the browser, content is grouped into "Notebook Panes" (cards) that maintain strict internal padding.

- **Desktop:** A 12-column grid with generous margins to simulate a desk surface.
- **Mobile:** A single-column stack where the "Paper" background fills the screen, using 16px side margins to prevent text from hitting the edge.
- **Spacing Rhythm:** Based on an 8px base unit. UI components should use 16px or 24px internal padding to maintain a breathable, "organized student" look.

## Elevation & Depth

Depth is created through **Tonal Layers** and **Physical Shadowing**.

- **Level 0 (Surface):** The Soft Paper White background.
- **Level 1 (Cards/Notebooks):** Subtle, large-radius shadows (0px 4px 20px rgba(0,0,0,0.05)) to make them look like sheets of paper resting on a table.
- **Level 2 (Interactive Elements):** Buttons and active chips use a "pressed" and "unpressed" state. Unpressed elements have a 2px offset shadow to provide a tactile, "clickable" game feel.
- **Level 3 (Modals/Pop-ups):** Use a backdrop blur (glassmorphism) to dim the "desk" behind the pop-up, focusing the player on the critical survival choice at hand.

## Shapes

We use the **Rounded (Level 2)** setting.

- Standard components (buttons, input fields) use a **0.5rem (8px)** corner radius.
- Larger containers like "Study Guides" or "Backpack Slots" use **1rem (16px)** to feel softer and more approachable.
- Circular elements are reserved for status avatars and coffee-cup icons to contrast against the generally rectangular, paper-based layout.

## Components

- **Buttons:** Primary buttons use University Blue with white text and a 2px bottom shadow. On click, the shadow disappears and the button translates 2px down to simulate a physical "press."
- **Cards (The "Notebook"):** Cards should feature a 2px solid border on the left side in Scholarly Gold or University Blue to mimic the spine of a notebook. Background should be pure white (#FFFFFF) against the Soft Paper White surface.
- **GPA Progress Bar:** A thick, horizontal bar with a "sketched" container border. The fill color transitions from Warning Red to Success Green as the player's GPA improves.
- **Survival Chips:** Small, pill-shaped indicators for "Caffeine Level," "Social Battery," and "Sleep." These use the label font (JetBrains Mono) for a data-driven look.
- **Input Fields:** Styled to look like underlined notebook paper rather than boxed containers. The focus state turns the underline into a bold Scholarly Gold.
- **Icons:** Use monolinear strokes. Key icons include a Graduation Cap (Level), Coffee Cup (Energy), Laptop (Study Action), and an Alarm Clock (Time Remaining).
