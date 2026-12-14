-- ТЗ 3.3: в БД ровно 0 упоминаний доноров. Каждая строка должна вернуть 0.
SELECT 'wp_posts' AS t, COUNT(*) AS n FROM wp_posts
 WHERE post_status <> 'trash' AND (post_title REGEXP 'fortu\\.ru|weekend-billiard|Фортун|109-93-53|WBC' OR post_content REGEXP 'fortu\\.ru|weekend-billiard|Фортун|109-93-53|WBC' OR post_excerpt REGEXP 'fortu\\.ru|weekend-billiard|Фортун|109-93-53|WBC' OR guid REGEXP 'fortu\\.ru|weekend-billiard')
UNION ALL SELECT 'wp_postmeta', COUNT(*) FROM wp_postmeta WHERE meta_value REGEXP 'fortu\\.ru|weekend-billiard|Фортун|109-93-53|WBC'
UNION ALL SELECT 'wp_postmeta _source_url', COUNT(*) FROM wp_postmeta WHERE meta_key = '_source_url'
UNION ALL SELECT 'wp_terms', COUNT(*) FROM wp_terms WHERE name REGEXP 'fortu\\.ru|weekend-billiard|Фортун|WBC'
UNION ALL SELECT 'wp_term_taxonomy', COUNT(*) FROM wp_term_taxonomy WHERE description REGEXP 'fortu\\.ru|weekend-billiard|Фортун|109-93-53|WBC'
UNION ALL SELECT 'wp_termmeta', COUNT(*) FROM wp_termmeta WHERE meta_value REGEXP 'fortu\\.ru|weekend-billiard|Фортун|109-93-53|WBC'
UNION ALL SELECT 'wp_options', COUNT(*) FROM wp_options WHERE option_value REGEXP 'fortu\\.ru|weekend-billiard|Фортун|109-93-53';
