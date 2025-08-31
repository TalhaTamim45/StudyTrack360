-- English Course Scores Table for StudyTrack360
-- This table stores individual English course scores for students

CREATE TABLE IF NOT EXISTS `english_course_scores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `course_name` varchar(20) NOT NULL,
  `score` decimal(5,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_course_unique` (`user_id`, `course_name`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `english_course_scores_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data for testing
INSERT INTO `english_course_scores` (`user_id`, `course_name`, `score`) VALUES
(1, 'ENG101', 85.5),
(1, 'ENG103', 78.0),
(1, 'ENG105', 82.5),
(2, 'ENG101', 92.0),
(2, 'ENG103', 88.5),
(2, 'ENG105', 90.0),
(3, 'ENG101', 75.0),
(3, 'ENG103', 72.5),
(3, 'ENG105', 78.0);

-- Add indexes for better performance
CREATE INDEX idx_user_id ON english_course_scores(user_id);
CREATE INDEX idx_course_name ON english_course_scores(course_name);
CREATE INDEX idx_score ON english_course_scores(score);
