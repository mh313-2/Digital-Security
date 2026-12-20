# AEH24 — Digital Security WordPress Theme

A bespoke, English-first, dark-only WordPress theme for Amin Ertebatat Hamoon.

## Design

- Editorial, photography-led visual direction
- Dark charcoal palette with restrained electric-lime accents
- Large typography, generous spacing and responsive image compositions
- Mobile navigation and subtle motion with reduced-motion support
- English content throughout; Persian/RTL is intentionally reserved for a future phase

## Install

1. Download `hamoon-custom-theme.zip` from the latest GitHub Release.
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload the ZIP and activate the theme.
4. Configure the primary navigation and contact details under **Appearance → Customize**.

## Image assets

The demo uses remotely hosted Unsplash photography in the homepage templates. Internet access is required to load these images. Before production, AEH24 should approve the selected imagery and confirm licensing/usage suitability, or replace it with owned/licensed local assets.

## Before launch

Confirm all service descriptions, company history, contact information, privacy and legal copy with AEH24. Test the theme against the target WordPress/PHP versions and installed plugins on a staging site.

## Release workflow

A push to a version branch named `v*` or a version tag named `v*` runs PHP syntax checks, builds an installable theme ZIP and publishes a GitHub Release with the ZIP attached.
