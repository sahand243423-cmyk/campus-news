-- FICTIONAL placeholders for testing only. Do not submit as real news.
USE campus_news;
INSERT INTO articles(category_id,title,summary,body) SELECT id,'[DEMO] Campus story placeholder','Fictional example for testing the layout.','Replace this with an original article written by your group.' FROM categories WHERE name='Campus';
INSERT INTO articles(category_id,title,summary,body) SELECT id,'[DEMO] Academic story placeholder','Fictional example for testing the category filter.','This is not an actual university event.' FROM categories WHERE name='Academic';
-- Remove test articles before submission: DELETE FROM articles WHERE title LIKE '[DEMO]%';
