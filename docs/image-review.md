# Frontend image review — 27 December 2026

Every one of the **28 property pages** and **7 development listing pages** was
captured at 1440×1000 and reviewed, alongside the image's natural dimensions,
displayed size, crop mode and load status. All **83 local image URLs** return
HTTP 200; there are no missing, external or orphaned references.

## Confirmed fixes applied

- **156 Elara:** all six listings and the development hero/cards used brochure
  and floor-plan pages as their primary image. A clean exterior cover was
  cropped from the official brochure cover and added as position 1 for all six
  listings, the development hero, card image and fallback gallery. Original
  floor plans remain as secondary gallery images.
- **Unity Parkside:** the four listings and their development cards led with
  portrait bedroom photos. Each listing's existing exterior/amenity `.webp`
  photo was moved to position 1. Cards now show building/pool/aerial imagery;
  interiors remain in the gallery.
- **Jabali Towers banner:** image alt text was fixed (it had been serializing
  the whole development object).
- The curation is repeatable and idempotent:
  `php artisan content:curate-covers --dry-run`.

## Property-by-property review

All covers use `object-fit: cover` and centre crop. Ratings: **Good** = clear,
representative, sufficient resolution; **Acceptable** = valid but with a crop
or subject limitation; **Needs client photography** = usable cover now, but
more/unique property imagery is required for a complete listing.

| Property | Current cover | Finding |
|---|---|---|
| Jabali Towers — Studio | 1494×2560 fallback, tall tower cropped to 16:10 | Acceptable — portrait crop; tower still clear |
| Jabali Towers — 1 Bedroom | 1600×750 fallback, wide tower + trees | Good |
| Jabali Towers — 2 Bedroom | 1494×2560 fallback, tall tower crop | Acceptable — same portrait treatment as Studio |
| Jabali Towers — 3 Bedroom | 1600×750 fallback, wide tower + trees | Good |
| NEXT Amani — Studio | 1680×699 fallback, wide rendering | Good |
| NEXT Amani — 1 Bedroom | 488×758 fallback | Acceptable — low-resolution portrait upscaled and cropped |
| NEXT Amani — 2 Bedroom | 1680×699 fallback, wide rendering | Good |
| NEXT Amani — 3 Bedroom Penthouse | 488×758 fallback | Acceptable — same low-resolution portrait limitation |
| Porini Point — 1 Bedroom | 5000×3751 fallback, safari scene | Acceptable — high quality, but wildlife rather than the building |
| Porini Point — 2 Bedroom | 2560×1921 fallback, aerial development | Good |
| Porini Point — 3 Bedroom | 5000×3751 fallback, safari scene | Acceptable — high quality, but wildlife rather than the building |
| Kijani Ridge — 1/4 Acre Plot | 1600×900 fallback, house exterior | Good |
| 156 Elara — 4 Bed Premium Triplex | Curated exterior cover + 12 original images | Cover fixed; secondary gallery is floor plans/brochure |
| 156 Elara — 4 Bed Premium Townhouse | Curated exterior cover + 2 originals | Cover fixed; secondary gallery is floor plans |
| 156 Elara — 4 Bed Standard Townhouse | Curated exterior cover + 1 floor plan | Cover fixed; needs unique property photos |
| 156 Elara — 3 Bed Townhouse | Curated exterior cover + 1 floor plan | Cover fixed; needs unique property photos |
| 156 Elara — 3 Bed Duplex | Curated exterior cover + 1 floor plan | Cover fixed; needs unique property photos |
| 156 Elara — 4 Bed Duplex | Curated exterior cover + 1 floor plan | Cover fixed; needs unique property photos |
| Silverhill — 3 Bed Townhouse | 1024×576 fallback, pool/clubhouse | Good |
| Silverhill — 4 Bed Townhouse | 1920×1080 fallback, white Georgian frontage | Good |
| Silverhill — 3 Bed with Study/DSQ | 1024×1024 fallback, spiral staircase | Acceptable — valid image, weak property cover (interior detail) |
| Silverhill — 3 Bed Standard Townhouse | 2560×1920 fallback, aerial neighbourhood | Good |
| Silverhill — 4 Bed Extended Townhouse | 1920×1080 fallback, street/terraces | Good |
| Silverhill — 3 Bed with DSQ | 1024×576 fallback, pool/clubhouse | Good |
| Unity Parkside — 2 Bed Standard Balcony | Exterior dusk `.webp` now position 1; 4 interiors follow | Fixed — strong exterior cover; video tour follows gallery |
| Unity Parkside — 2 Bed Double Balcony | Exterior `.webp` now position 1; 4 interiors follow | Fixed — strong exterior cover; video tour follows gallery |
| Unity Parkside — 3 Bed Standard Balcony | Pool/amenity `.webp` now position 1; 4 interiors follow | Fixed — distinct amenity cover; video tour follows gallery |
| Unity Parkside — 3 Bed Long Balcony | Development/aerial `.webp` now position 1; 4 interiors follow | Fixed — distinct development cover; video tour follows gallery |

### Remaining editorial recommendations

1. **156 Elara:** the same clean exterior cover is reused for all six listings
   because it is the only clean exterior photo in the supplied assets. Real
   per-unit photography is the highest-value content improvement.
2. **NEXT Amani:** replace the 488px-wide portrait render used on 1 Bedroom and
   Penthouse with a high-resolution landscape source.
3. **Porini Point:** consider using the aerial/building photo for 1 Bedroom and
   3 Bedroom cards if literal property representation is preferred over the
   safari-lifestyle image.
4. **Silverhill Study/DSQ:** swap the spiral-staircase cover for a Georgian
   exterior; the staircase works better as a secondary image.
5. **Jabali Towers:** two cards alternate between portrait and landscape
   compositions. A consistent landscape set would make the card grid calmer.

## Development page review

| Development page | Banner / hero | Property cards |
|---|---|---|
| Jabali Towers | 1600×750 building landscape — **Good** | 4 cards load; two landscape, two portrait crops — Acceptable/Good |
| Porini Point | High-res aerial development — **Good** | 3 cards: aerial + two safari scenes — Acceptable; consistent building imagery optional |
| NEXT Amani | Wide rendering cropped to banner — **Good** | Two wide cards Good; two 488px portrait cards Acceptable |
| 156 Elara | Curated clean exterior — **Fixed/Good** | All 6 now use clean exterior; repeated cover until unique property photos are supplied |
| Kijani Ridge | 1600×900 house exterior — **Good** | Single 1600×900 card — Good |
| Silverhill | Pool/clubhouse landscape — **Good** | All 6 load; 5 representative exteriors/amenities, one staircase cover Acceptable |
| Unity Parkside | High-res building landscape — **Good** | All 4 now use distinct exterior/pool/aerial covers — **Fixed/Good** |

All property hero frames are 768×480 on the tested desktop viewport; gallery
pages use an 849×480 main image plus two 419×234 thumbnails. The portrait Unity
interiors therefore remain better suited to the thumbnails and lightbox than
to the main cover — which is why the landscape exterior/amenity image is now
position 1.
