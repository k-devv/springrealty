# Spring Realty admin guide

Sign in at `/login` and open `/admin`. The workspace opens on **Developments**:
choose a development to manage all properties inside it.

## Daily tasks

### Add a property

1. Click **New Property**.
2. Choose its **Development**, fill the title, price and the details the client
   should see.
3. Add features separated by commas or new lines.
4. Click **Create Property**.
5. Add images in the **Photography** section and click **Save Property**.

### Edit a property

Click **Edit** on a row. Change only what is needed and click **Save Property**.
The public page updates immediately. Changes are recorded in **Property Logs**
with the time shown in Nairobi time.

Filters apply immediately: choosing a Development, Unit Type or Status reloads
the list with that filter, and typing in Search applies after a short pause.

### Manage images

- Upload multiple images at once: JPG, PNG, WebP, AVIF or GIF, 5 MB maximum each.
- **Order 1** is the cover image. Change the order numbers and save to reorder.
- Tick **Remove** and save to permanently delete a local image.
- New images are appended after the current gallery.
- If a listing has no images yet, its development gallery is shown instead.

### Manage developments

Open **Developments**. The workspace has a searchable list of all developments
on the left; tap one to see every property inside it on the right.

- **Open** on a property card goes straight to that property's full editor.
- **Edit development** manages its card/hero images and fallback gallery.
- **Delete** on a property card removes that listing and its local images.

Create new properties from the **Properties** tab. Choose the development in
the property form; the listing then appears inside that development here.

A development cannot be deleted while properties are assigned to it; move or
delete those listings first.

### Theme

The workspace defaults to dark mode. Use the moon/sun button at the top right
to switch to light mode; the choice is remembered on that browser.

## Safety rules

- Deleting a property removes its images. This cannot be undone.
- Changing a title does not change its public URL slug; links stay stable.
- Existing external image URLs are treated safely and can be localized by the
  maintenance command; they are never deleted from another website.
