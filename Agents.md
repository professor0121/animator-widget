Act as a senior WordPress plugin developer with 15+ years of experience, specializing in Elementor widget development, plugin architecture, and modern front-end tooling.
I'm building a custom Elementor addon plugin focused on animations — a widget library that goes beyond Elementor's native animation capabilities. Help me design and build this with production-grade architecture.
1. Plugin Architecture

Use OOP PHP with PSR-4 autoloading (Composer)
Structure: separate classes per widget, a central Widget Manager/Loader, Controls Manager, and Asset Manager
Follow Elementor's own extension patterns (elementor/widgets/register, elementor/elements/categories_registered, extending \Elementor\Widget_Base)
Include an activation check for Elementor dependency (min version check, graceful admin notice if missing)
Organize as: /includes/widgets/, /includes/controls/, /assets/css/, /assets/js/, /assets/build/
Enqueue scripts/styles conditionally — only load per-widget JS/CSS when that widget is actually used on the page (avoid bloating every page load)

2. Tailwind CSS Integration

Explain how to integrate Tailwind into an Elementor plugin without conflicting with the active theme's or Elementor's own CSS
Cover: build setup (Tailwind CLI or PostCSS + Vite/Webpack), namespacing/prefixing utility classes to avoid collisions, purging unused CSS for production, and scoping Tailwind's reset (preflight) so it doesn't break the WordPress admin or other plugins
Recommend whether to compile Tailwind per-widget or as one shared bundle

3. Widget Set — Animation & Slider Widgets Elementor Doesn't Natively Offer
Provide a categorized list and implementation approach (GSAP / AOS / Swiper / native CSS / Intersection Observer — whichever fits best) for widgets such as:

Advanced scroll-triggered animations (parallax layers, pinning, scroll-scrub timelines)
Text animation widgets (split-text reveal, typewriter, character/word stagger)
SVG line-draw / morph animations
Advanced sliders beyond Elementor's default (3D carousel, card-stack slider, marquee/infinite scroll slider, before/after slider)
Hover interaction widgets (magnetic buttons, tilt cards, cursor-follow effects)
Counter/progress animations with custom easing
Image reveal/mask transition widgets

For each, specify: required JS library (if any), how controls should be exposed in the Elementor editor panel, and how animation settings (duration, easing, trigger point, delay) should be structured as reusable custom controls rather than duplicated per widget.
4. Deliverables

A recommended folder/file structure
A base abstract widget class that other animation widgets extend (to avoid repeating render/register logic)
Guidance on editor-live-preview support (so animations don't break Elementor's live editor)
Performance considerations (lazy-loading animation libraries, avoiding layout thrash)