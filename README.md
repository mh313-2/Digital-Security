# AEH24 Digital Security — WordPress Theme

A custom, lightweight WordPress theme concept for a modern cybersecurity company.

## Create a release

1. Open the repository's **Actions** tab.
2. Select **Build and publish WordPress theme release**.
3. Click **Run workflow**.
4. Keep the version as `v1.0.0` (or enter another version) and run it.
5. When the workflow succeeds, open **Releases**. The release will include `hamoon-custom-theme.zip`, ready to upload to WordPress.

The workflow validates PHP syntax, packages the theme folder contents at the ZIP root, creates the GitHub Release and attaches the installable ZIP. It can also publish automatically when a `v*` tag is pushed.

## Install

1. Download `hamoon-custom-theme.zip` from the GitHub Release assets.
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload the ZIP and activate the theme.
4. Review the site on a staging installation before using it in production.

## Theme features

- Responsive custom homepage
- Persian RTL layout
- Service, about, methodology and contact sections
- Blog, page, single-post and 404 templates
- Lightweight vanilla JavaScript interactions
- No paid page builder required

## Project structure

Theme source files live in `hamoon-custom-theme/`.

## Important

This is an initial implementation. Test it with your WordPress version, active plugins, hosting configuration and real contact details before deploying it to a production website. Review all copy and claims with the business owner.

## License

No license has been assigned yet. Do not assume the code is open source for redistribution until a license is added.
