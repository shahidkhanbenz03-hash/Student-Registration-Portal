# Product Image Sync - Task Tracker

## Plan: Clean Synchronization Flow for UpdateProduct

### Step 1: Read current images from DB ── getProductImages(pool, id)
- [x] Already have the helper function

### Step 2: Compare current images vs existingImages from frontend
- Determine which images to delete (in DB but not in existingImages)

### Step 3: Delete removed images
- [ ] Fetch ImageURLs of images to delete (for file cleanup)
- [ ] Delete from ProductImages table using parameterized query
- [ ] Delete physical files from uploads/products/ using fs.unlink

### Step 4: Insert new uploaded images
- [ ] Insert each new image with proper IsPrimary flag
- [ ] Only mark first new as primary if NO existing images remain

### Step 5: Recalculate IsPrimary for remaining existing images
- [ ] Set first remaining existing image as IsPrimary=1
- [ ] Set all other remaining existing images as IsPrimary=0

### Step 6: Update Products.ProductImage
- [ ] Set to the primary image's URL (first remaining existing OR first new)

### Step 7: Verify
- [ ] Test end-to-end update flow
</｜｜DSML｜｜parameter>
</｜｜DSML｜｜invoke>
</｜｜DSML｜｜tool_calls>
