# Custom website images

Place your own static website images in this folder. They will be available under `/images/`.

For example, add `hero.jpg` here and reference it in a view with:

```php
<img src="<?= base_url('images/hero.jpg') ?>" alt="Describe the image">
```

Use JPG, PNG, or WebP files optimized for the web. Keep private or unpublished uploads out of this public folder; use the authenticated owner photo uploader for those. The uploader stores files privately until you publish them.
