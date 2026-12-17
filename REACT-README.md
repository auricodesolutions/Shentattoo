# Shen Tattoo Studio — React

The new website uses React and Vite. The existing PHP site, admin dashboard, database, and APIs remain available in the project.

## Run locally

```sh
npm install
npm run dev
```

Open the local URL printed by Vite. Create a production bundle with `npm run build`, and preview it with `npm run preview`.

## Included

- Responsive gold, charcoal, and ivory design based on the studio logo.
- Smooth anchor scrolling, scroll reveals, animated typography strip, and image hover transitions. Reduced motion preferences are respected.
- Gallery filters and keyboard-accessible image dialogs.
- Consultation form that prepares a WhatsApp message to the studio's existing number. Visitors must send the message in WhatsApp; this does not create a database booking.
- Existing local images, studio address, opening hours, phone number, and social profiles.

The React frontend does not yet integrate with the PHP admin gallery, reviews, or booking database. Gallery entries are configured in `src/main.jsx`; confirm their style labels before publishing. Studio contact details come from the existing `index.php` and should be reviewed before launch.

## Deployment

Deploy the contents of `dist` to any static web host. The build copies the existing assets to `dist/assets`. Do not upload PHP configuration or admin files to a static host. To retain the PHP admin, serve it separately on a PHP/MySQL server.

The reference website could not be retrieved during implementation, so this is an original design guided by the requested smooth experience and the supplied branding.

## React structure

- `src/main.jsx`: entry point and page selection.
- `src/pages/HomePage.jsx`: homepage composition, scrolling, and dialog state.
- `src/pages/GalleryPage.jsx`, `src/pages/ReviewsPage.jsx`: standalone pages.
- `src/components/`: Navbar, Hero, Showcase, About, Reviews, Services, FAQ, Contact, Footer, and shared image, review, and dialog components.
- `src/data/studio.js`, `src/data/reviews.js`: shared studio values and supplied client reviews.
- Each component and page imports its matching `.css` file (for example `Hero.jsx` imports `Hero.css`).
- `src/style.css`: shared reset, design tokens, typography, buttons, and animation utilities.
