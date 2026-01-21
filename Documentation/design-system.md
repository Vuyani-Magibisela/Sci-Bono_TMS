# Sci-Bono 3D Digital Twin Project - Design System

## Visual Identity & Brand Philosophy

The design system embodies **precision**, **innovation**, and **accessibility** - reflecting the cutting-edge nature of 3D digital modeling while maintaining educational clarity. Our aesthetic draws inspiration from modern data visualization interfaces, technical dashboards, and clean architectural spaces.

---

## Color Palette

### Primary Colors
```css
--primary-navy: #1a1d29;        /* Deep navy for headers and primary text */
--primary-blue: #2563eb;        /* Vibrant blue for CTAs and links */
--primary-accent: #3b82f6;      /* Lighter blue for hover states */
```

### Secondary Colors
```css
--secondary-warm: #f59e0b;      /* Warm amber for highlights and success states */
--secondary-orange: #ea580c;    /* Orange for render/progress indicators */
--secondary-green: #10b981;     /* Success green for status indicators */
--secondary-red: #ef4444;       /* Error/warning red */
```

### Neutral Palette
```css
--neutral-900: #111827;         /* Darkest text */
--neutral-800: #1f2937;         /* Dark backgrounds */
--neutral-700: #374151;         /* Medium dark text */
--neutral-600: #4b5563;         /* Subdued text */
--neutral-500: #6b7280;         /* Placeholder text */
--neutral-400: #9ca3af;         /* Light borders */
--neutral-300: #d1d5db;         /* Light borders */
--neutral-200: #e5e7eb;         /* Very light backgrounds */
--neutral-100: #f3f4f6;         /* Lightest backgrounds */
--neutral-50: #f9fafb;          /* Pure light */
--white: #ffffff;               /* Pure white */
```

### Glassmorphism & Effects
```css
--glass-bg: rgba(255, 255, 255, 0.1);
--glass-border: rgba(255, 255, 255, 0.2);
--backdrop-blur: blur(20px);
--shadow-soft: 0 8px 32px rgba(0, 0, 0, 0.1);
--shadow-medium: 0 12px 48px rgba(0, 0, 0, 0.15);
--shadow-strong: 0 20px 64px rgba(0, 0, 0, 0.2);
```

---

## Typography

### Font Families
```css
--font-primary: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
--font-mono: 'JetBrains Mono', 'SF Mono', Monaco, Consolas, monospace;
--font-display: 'Plus Jakarta Sans', 'Inter', sans-serif;
```

### Type Scale
```css
/* Display Headings */
--text-5xl: 3rem;      /* 48px - Hero headings */
--text-4xl: 2.25rem;   /* 36px - Main page titles */
--text-3xl: 1.875rem;  /* 30px - Section headings */
--text-2xl: 1.5rem;    /* 24px - Card titles */
--text-xl: 1.25rem;    /* 20px - Subheadings */

/* Body Text */
--text-lg: 1.125rem;   /* 18px - Large body text */
--text-base: 1rem;     /* 16px - Default body */
--text-sm: 0.875rem;   /* 14px - Small text */
--text-xs: 0.75rem;    /* 12px - Captions */
```

### Line Heights
```css
--leading-tight: 1.25;
--leading-normal: 1.5;
--leading-relaxed: 1.625;
--leading-loose: 2;
```

### Font Weights
```css
--font-light: 300;
--font-normal: 400;
--font-medium: 500;
--font-semibold: 600;
--font-bold: 700;
--font-extrabold: 800;
```

---

## Spacing System

### Base Unit: 4px
```css
--space-1: 0.25rem;    /* 4px */
--space-2: 0.5rem;     /* 8px */
--space-3: 0.75rem;    /* 12px */
--space-4: 1rem;       /* 16px */
--space-5: 1.25rem;    /* 20px */
--space-6: 1.5rem;     /* 24px */
--space-8: 2rem;       /* 32px */
--space-10: 2.5rem;    /* 40px */
--space-12: 3rem;      /* 48px */
--space-16: 4rem;      /* 64px */
--space-20: 5rem;      /* 80px */
--space-24: 6rem;      /* 96px */
```

---

## Layout & Grid

### Container Sizes
```css
--container-sm: 640px;
--container-md: 768px;
--container-lg: 1024px;
--container-xl: 1280px;
--container-2xl: 1536px;
```

### Grid System
```css
.grid-container {
  display: grid;
  gap: var(--space-6);
  padding: 0 var(--space-4);
}

.grid-12 { grid-template-columns: repeat(12, 1fr); }
.grid-8 { grid-template-columns: repeat(8, 1fr); }
.grid-6 { grid-template-columns: repeat(6, 1fr); }
.grid-4 { grid-template-columns: repeat(4, 1fr); }
.grid-3 { grid-template-columns: repeat(3, 1fr); }
.grid-2 { grid-template-columns: repeat(2, 1fr); }
```

---

## Component Library

### Buttons

#### Primary Button
```css
.btn-primary {
  background: linear-gradient(135deg, var(--primary-blue), var(--primary-accent));
  color: var(--white);
  padding: var(--space-3) var(--space-6);
  border-radius: 12px;
  font-weight: var(--font-medium);
  font-size: var(--text-sm);
  border: none;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: var(--shadow-soft);
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-medium);
}
```

#### Secondary Button
```css
.btn-secondary {
  background: var(--glass-bg);
  color: var(--neutral-700);
  border: 1px solid var(--glass-border);
  backdrop-filter: var(--backdrop-blur);
  padding: var(--space-3) var(--space-6);
  border-radius: 12px;
  font-weight: var(--font-medium);
  transition: all 0.2s ease;
}
```

#### Icon Button
```css
.btn-icon {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  backdrop-filter: var(--backdrop-blur);
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}
```

### Cards

#### Glass Card
```css
.card-glass {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  backdrop-filter: var(--backdrop-blur);
  border-radius: 20px;
  padding: var(--space-6);
  box-shadow: var(--shadow-soft);
  transition: all 0.3s ease;
}

.card-glass:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-medium);
}
```

#### Content Card
```css
.card-content {
  background: var(--white);
  border-radius: 16px;
  padding: var(--space-6);
  box-shadow: var(--shadow-soft);
  border: 1px solid var(--neutral-200);
}
```

#### Status Card
```css
.card-status {
  background: var(--neutral-800);
  color: var(--white);
  border-radius: 16px;
  padding: var(--space-5);
  position: relative;
  overflow: hidden;
}

.card-status::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--secondary-green), var(--secondary-warm));
}
```

### Navigation

#### Top Navigation
```css
.nav-top {
  background: var(--glass-bg);
  backdrop-filter: var(--backdrop-blur);
  border-bottom: 1px solid var(--glass-border);
  padding: var(--space-4) 0;
  position: sticky;
  top: 0;
  z-index: 50;
}

.nav-item {
  padding: var(--space-2) var(--space-4);
  border-radius: 8px;
  color: var(--neutral-600);
  text-decoration: none;
  font-weight: var(--font-medium);
  transition: all 0.2s ease;
}

.nav-item:hover,
.nav-item.active {
  background: var(--primary-blue);
  color: var(--white);
}
```

### Forms

#### Input Fields
```css
.input-field {
  width: 100%;
  padding: var(--space-3) var(--space-4);
  border: 1px solid var(--neutral-300);
  border-radius: 12px;
  font-size: var(--text-base);
  background: var(--white);
  transition: all 0.2s ease;
}

.input-field:focus {
  outline: none;
  border-color: var(--primary-blue);
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}
```

#### Toggle Switch
```css
.toggle {
  width: 52px;
  height: 28px;
  background: var(--neutral-300);
  border-radius: 14px;
  position: relative;
  cursor: pointer;
  transition: all 0.3s ease;
}

.toggle.active {
  background: var(--primary-blue);
}

.toggle::after {
  content: '';
  width: 24px;
  height: 24px;
  background: var(--white);
  border-radius: 50%;
  position: absolute;
  top: 2px;
  left: 2px;
  transition: all 0.3s ease;
  box-shadow: var(--shadow-soft);
}

.toggle.active::after {
  transform: translateX(24px);
}
```

---

## Data Visualization

### Progress Indicators
```css
.progress-ring {
  width: 120px;
  height: 120px;
  position: relative;
}

.progress-circle {
  stroke: var(--neutral-200);
  stroke-width: 8;
  fill: none;
}

.progress-circle.active {
  stroke: url(#progressGradient);
  stroke-linecap: round;
  transition: stroke-dashoffset 0.5s ease;
}
```

### Status Badges
```css
.badge {
  display: inline-flex;
  align-items: center;
  padding: var(--space-1) var(--space-3);
  border-radius: 20px;
  font-size: var(--text-xs);
  font-weight: var(--font-medium);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.badge-success {
  background: rgba(16, 185, 129, 0.1);
  color: var(--secondary-green);
}

.badge-warning {
  background: rgba(245, 158, 11, 0.1);
  color: var(--secondary-warm);
}

.badge-error {
  background: rgba(239, 68, 68, 0.1);
  color: var(--secondary-red);
}
```

---

## Animation & Transitions

### Easing Functions
```css
--ease-in-out: cubic-bezier(0.4, 0, 0.2, 1);
--ease-out: cubic-bezier(0, 0, 0.2, 1);
--ease-in: cubic-bezier(0.4, 0, 1, 1);
--ease-bounce: cubic-bezier(0.68, -0.55, 0.265, 1.55);
```

### Common Animations
```css
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes scaleIn {
  from {
    opacity: 0;
    transform: scale(0.9);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

@keyframes shimmer {
  0% { background-position: -200% 0; }
  100% { background-position: 200% 0; }
}

.animate-fadeInUp {
  animation: fadeInUp 0.5s var(--ease-out);
}

.animate-scaleIn {
  animation: scaleIn 0.3s var(--ease-out);
}
```

---

## 3D & Technical Elements

### 3D Model Viewer Container
```css
.model-viewer {
  background: radial-gradient(circle at center, var(--neutral-900), var(--neutral-800));
  border-radius: 20px;
  position: relative;
  overflow: hidden;
  min-height: 400px;
}

.model-controls {
  position: absolute;
  bottom: var(--space-4);
  left: var(--space-4);
  right: var(--space-4);
  display: flex;
  gap: var(--space-2);
  backdrop-filter: var(--backdrop-blur);
  background: var(--glass-bg);
  padding: var(--space-3);
  border-radius: 12px;
}
```

### Technical Metadata Display
```css
.tech-info {
  font-family: var(--font-mono);
  font-size: var(--text-xs);
  color: var(--neutral-500);
  background: var(--neutral-100);
  padding: var(--space-2) var(--space-3);
  border-radius: 6px;
  border-left: 3px solid var(--primary-blue);
}
```

---

## Responsive Breakpoints

```css
/* Mobile First Approach */
@media (min-width: 640px) { /* sm */ }
@media (min-width: 768px) { /* md */ }
@media (min-width: 1024px) { /* lg */ }
@media (min-width: 1280px) { /* xl */ }
@media (min-width: 1536px) { /* 2xl */ }
```

### Mobile Adaptations
```css
@media (max-width: 767px) {
  .card-glass {
    padding: var(--space-4);
    border-radius: 16px;
  }
  
  .btn-primary {
    width: 100%;
    padding: var(--space-4);
  }
  
  .nav-top {
    padding: var(--space-3) 0;
  }
}
```

---

## Accessibility

### Focus States
```css
.focus-visible {
  outline: 2px solid var(--primary-blue);
  outline-offset: 2px;
}

button:focus-visible,
input:focus-visible,
a:focus-visible {
  outline: 2px solid var(--primary-blue);
  outline-offset: 2px;
}
```

### Screen Reader Support
```css
.sr-only {
  position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border: 0;
}
```

---

## Usage Guidelines

### Do's
- Use glassmorphism effects for overlay elements
- Maintain consistent spacing using the 4px base unit
- Implement smooth transitions for all interactive elements
- Use the monospace font for technical data and measurements
- Apply proper contrast ratios (minimum 4.5:1 for normal text)

### Don'ts
- Don't mix different border radius sizes within the same component group
- Avoid using colors outside the defined palette
- Don't apply animations longer than 0.5s for UI interactions
- Avoid placing text directly over complex 3D renders without proper contrast

### Color Accessibility
- All text meets WCAG 2.1 AA standards
- Interactive elements have clear focus indicators
- Status colors are supplemented with icons or text labels
- High contrast mode support through CSS custom properties

---

*This design system ensures a cohesive, professional, and accessible user experience that reflects the innovative nature of the Sci-Bono 3D Digital Twin project while maintaining clarity for all stakeholders.*