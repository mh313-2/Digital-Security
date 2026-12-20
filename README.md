# AEH24 — Digital Security WordPress Theme

A bespoke, English-first, dark-only WordPress theme for Amin Ertebatat Hamoon.

## Design

- Editorial, photography-led visual direction inspired by the strong image composition and restrained storytelling of the supplied references.
- Real-world documentary, infrastructure and architectural photography — no AI-generated cyberpunk artwork.
- Dark charcoal palette with restrained electric-lime accents.
- Large typography, generous spacing and responsive image compositions.
- Mobile navigation and subtle motion with reduced-motion support.
- English content throughout; Persian/RTL is intentionally reserved for a future phase.

## Install

1. Download `hamoon-custom-theme.zip` from the latest GitHub Release.
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload the ZIP and activate the theme.
4. Configure the primary navigation and contact details under **Appearance → Customize**.

## Photography

The current homepage uses selected real photography hosted by Unsplash, LaFibre.info, Gcore, Vodafone and other source publishers. The image sources, original reference pages and placements are documented in [IMAGE-SOURCES.md](hamoon-custom-theme/IMAGE-SOURCES.md). Images are remotely hosted and require internet access. Confirm usage rights and replace with approved locally hosted files if required before production.

## Before launch

Confirm all service descriptions, company history, contact information, privacy and legal copy with AEH24. Test the theme against the target WordPress/PHP versions and installed plugins on a staging site.

## Release workflow

A push to a version branch named `v*` or a version tag named `v*` runs PHP syntax checks, builds an installable theme ZIP and publishes a GitHub Release with the ZIP attached.
