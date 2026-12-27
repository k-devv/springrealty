# Spring Realty admin guide

Sign in at `/login` and open `/admin`. The workspace opens on **Properties**.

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

### Manage images

- Upload multiple images at once: JPG, PNG, WebP, AVIF or GIF, 5 MB maximum each.
- **Order 1** is the cover image. Change the order numbers and save to reorder.
- Tick **Remove** and save to permanently delete a local image.
- New images are appended after the current gallery.
- If a listing has no images yet, its development gallery is shown instead.

### Manage developments

Open **Developments** to edit the seven development cards. Card and hero images
can be replaced or removed. The fallback gallery supplies images for listings
without their own photos. A development cannot be deleted while properties are
assigned to it; move or delete those listings first.

### Theme

The workspace defaults to dark mode. Use the moon/sun button at the top right
to switch to light mode; the choice is remembered on that browser.

## Safety rules

- Deleting a property removes its images. This cannot be undone.
- Changing a title does not change its public URL slug; links stay stable.
- Existing external image URLs are treated safely and can be localized by the
  maintenance command; they are never deleted from another website.
