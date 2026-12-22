# Design System

## Art direction

**Industrial Editorial × Premium Technology**

The site should feel like a carefully art-directed hardware reference, not a generic SaaS dashboard. Combine editorial typography, technical annotation, high-quality component imagery, asymmetric composition, and restrained interface chrome.

## Color tokens

### Dark theme

| Token | Value | Use |
|---|---|---|
| --color-bg | #101820 | Main page background |
| --color-surface | #17232D | Cards and navigation surfaces |
| --color-surface-raised | #202F3B | Hovered or elevated surfaces |
| --color-text | #EAF1F4 | Main text |
| --color-muted | #9AAAB4 | Supporting text |
| --color-border | #30414C | Dividers and outlines |
| --color-accent | #58C7D8 | Links, focus, active states |
| --color-accent-strong | #2A9FB5 | Strong accent actions |
| --color-accent-contrast | #07191D | Text on accent-filled controls |

### Light theme

| Token | Value | Use |
|---|---|---|
| --color-bg | #F3F1EA | Main page background |
| --color-surface | #FFFEFA | Cards and navigation surfaces |
| --color-surface-raised | #E9E7DF | Hovered or elevated surfaces |
| --color-text | #18252D | Main text |
| --color-muted | #5B6870 | Supporting text |
| --color-border | #D8DCD7 | Dividers and outlines |
| --color-accent | #006878 | Links, focus, active states |
| --color-accent-strong | #086D7D | Strong accent actions |
| --color-accent-contrast | #FFFEFA | Text on accent-filled controls |

The accent color is functional, not decorative. Use it selectively for active states, links, focus indicators, and a small number of key details.

## Typography

- Use a highly legible sans-serif stack with reliable Arabic and Latin fallbacks.
- Suggested stack: `Inter, "Segoe UI", Tahoma, Arial, sans-serif`.
- Use a restrained type scale with clear contrast between display headings, section headings, body copy, and technical metadata.
- Keep technical labels and numeric metadata compact, but never reduce body text below comfortable reading size.
- Use uppercase sparingly for short English technical labels; do not force uppercase on long copy.

## Layout

- Use a centered content container with a practical maximum width around 1440px.
- Use a consistent spacing scale based on 4px increments.
- Prefer generous vertical rhythm and readable line lengths.
- Use asymmetric layouts for feature moments, especially the home hero and featured component.
- Use a consistent catalog grid, but vary hierarchy and imagery so the page does not become a wall of identical cards.
- Keep navigation and content hierarchy predictable across routes.
- Ensure mobile layouts are intentionally composed, not merely compressed desktop layouts.

## Component imagery

- Prefer clear, high-resolution photography or carefully prepared illustrations of actual hardware.
- Keep image ratios intentional and consistent within a given component context.
- Use object-fit and focal positioning to avoid accidental cropping of important hardware details.
- Provide meaningful alt text.
- Do not depend on remote image URLs as the only source for essential project content; store the selected release images locally in the public assets directory when licensing and file size permit.

## Motion

Motion should communicate hierarchy and state, not compete with content.

- Micro-interactions: approximately 160–220ms.
- Menu and panel transitions: approximately 220–320ms.
- Larger entrance transitions: use sparingly and keep them short.
- Prefer opacity and transform over layout-affecting animation.
- Avoid perpetual animation, parallax-heavy effects, and motion on every element.
- Respect `prefers-reduced-motion: reduce` by removing or substantially reducing nonessential movement.
- Navigation transitions must not block access to content or make back/forward navigation feel sluggish.

## Theme behavior

- Support `dark` and `light` themes through shared semantic CSS custom properties.
- On the first visit, follow the operating system preference.
- When the user manually changes the theme, persist that choice in localStorage.
- Apply the saved theme consistently across all pages.
- Initialize the theme before the main stylesheet paints where practical to reduce theme flash.
- Keep contrast, borders, focus states, imagery, and hover states correct in both themes.

## Accessibility and responsive quality

- Maintain visible keyboard focus.
- Use semantic HTML and descriptive control labels.
- Do not communicate state by color alone.
- Ensure comfortable contrast in both themes.
- Provide touch-friendly targets on mobile.
- Test the layout at narrow phone, tablet, laptop, and wide desktop widths.
- Respect reduced-motion preferences.

## Anti-patterns to avoid

- Generic dashboard templates.
- Repeating identical cards for every section.
- Excessive glassmorphism, glow, gradients, or neon outlines.
- Oversized rounded corners on every element.
- Decorative motion without user value.
- Tiny low-contrast labels.
- Arbitrary icon usage or emoji as interface decoration.
- Visual effects that slow rendering or harm readability.


## Arabic and right-to-left presentation

- Set the document language and direction from the active locale: English uses LTR and Arabic uses RTL.
- Mirror directional layout elements where that improves reading order, including navigation, editorial columns, and detail panels.
- Prefer CSS logical properties for new directional spacing and positioning.
- Use Arabic-capable system font fallbacks and avoid applying negative tracking or Latin-style letter spacing to Arabic headings and labels.
- Keep mixed-script technical values readable with direction-aware rendering; preserve standard hardware acronyms such as CPU, GPU, RAM, SSD, and PCIe.
- Translate interface copy, component titles, categories, and specification labels/values. Do not leave the main user journey partially localized.


## Contrast review

The normal-text color pairs in both themes are checked against the WCAG 2.2 AA contrast minimum of 4.5:1. The light-theme muted and accent colors were darkened slightly, and accent-filled controls use a dedicated high-contrast foreground token. This is a code-based token review, not a claim of full WCAG conformance for every rendered state or third-party user-agent combination.
