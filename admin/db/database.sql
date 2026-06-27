-- University of Okara Admin Panel Database Schema
CREATE DATABASE IF NOT EXISTS uo_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE uo_admin;

CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(200),
  email VARCHAR(200),
  role ENUM('super_admin','editor','moderator') DEFAULT 'editor',
  is_active TINYINT(1) DEFAULT 1,
  last_login DATETIME,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Default admin: username=3killers, password=patnership
INSERT INTO admin_users (username, password, full_name, role) VALUES
('3killers', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Admin', 'super_admin');

CREATE TABLE IF NOT EXISTS activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  action VARCHAR(255),
  module VARCHAR(100),
  details TEXT,
  ip_address VARCHAR(50),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value LONGTEXT,
  setting_group VARCHAR(100) DEFAULT 'general',
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO settings (setting_key, setting_value, setting_group) VALUES
('site_name','University of Okara','general'),
('site_tagline','Est. 2016 · Punjab, Pakistan','general'),
('site_logo','assets/images/logo-crest.png','general'),
('site_favicon','assets/images/favicon-32.png','general'),
('primary_color','#0B2547','appearance'),
('secondary_color','#D9A52B','appearance'),
('maintenance_mode','0','general'),
('meta_title','University of Okara - Quality Higher Education','seo'),
('meta_description','University of Okara - A public-sector university in Renala Khurd, Okara, established 2016.','seo'),
('meta_keywords','University of Okara, UO, higher education, Okara','seo'),
('analytics_code','','seo'),
('facebook_pixel','','seo'),
('og_image','assets/images/og-cover.jpg','seo'),
('robots_txt','User-agent: *\nAllow: /\nDisallow: /admin/','seo'),
('phone','044-2636060','contact'),
('email','info@uo.edu.pk','contact'),
('address','2 KM Multan Road, Renala Khurd Bypass, Okara, Punjab, Pakistan','contact'),
('whatsapp','','contact'),
('google_map','','contact'),
('office_hours','Mon-Fri: 8:00 AM - 4:00 PM','contact'),
('facebook_url','https://www.facebook.com/okarauniversityofficial/','social'),
('twitter_url','','social'),
('instagram_url','','social'),
('linkedin_url','','social'),
('youtube_url','','social'),
('tiktok_url','','social'),
('footer_description','A public-sector university in Renala Khurd, Okara, established 2016.','footer'),
('footer_copyright','© 2026 University of Okara. All rights reserved.','footer'),
('footer_developer','Built with care for UO students.','footer'),
('vc_name','Office of the Vice Chancellor','homepage'),
('vc_message','As Vice Chancellor, I extend a warm welcome to every admission aspirant of University of Okara.','homepage'),
('vc_photo','assets/images/vc-portrait.svg','homepage'),
('about_text','A public-sector university in Renala Khurd, Okara, established 2016.','homepage'),
('welcome_text','Welcome to University of Okara','homepage'),
('stat_students','15000+','homepage'),
('stat_faculty','500+','homepage'),
('stat_departments','60+','homepage'),
('stat_years','8+','homepage'),
('visitors_count','0','general');

CREATE TABLE IF NOT EXISTS sliders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  subtitle TEXT,
  button_text VARCHAR(100),
  button_link VARCHAR(500),
  button2_text VARCHAR(100),
  button2_link VARCHAR(500),
  image VARCHAR(500),
  display_order INT DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO sliders (title,subtitle,button_text,button_link,button2_text,button2_link,image,display_order) VALUES
('Welcome to University of Okara','A public-sector university committed to quality, HEC-recognized higher education.','Explore Programs','academics.html','Apply Now','admissions.html','assets/images/campus-main.png',1),
('Admissions Open','Apply for undergraduate and postgraduate programs across 7 faculties.','Apply Online','admissions.html','View Merit List','admissions.html#merit-list','assets/images/slide-admissions.svg',2),
('Research & Innovation','Advancing knowledge through applied research in sciences, technology and social sciences.','View Research','research.html','Our Faculties','faculties.html','assets/images/slide-research.svg',3);

CREATE TABLE IF NOT EXISTS announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(500) NOT NULL,
  content LONGTEXT,
  pdf_file VARCHAR(500),
  image VARCHAR(500),
  is_published TINYINT(1) DEFAULT 1,
  is_pinned TINYINT(1) DEFAULT 0,
  scheduled_at DATETIME,
  expires_at DATETIME,
  created_by INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS news (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(500) NOT NULL,
  slug VARCHAR(500),
  category VARCHAR(100),
  content LONGTEXT,
  thumbnail VARCHAR(500),
  author VARCHAR(200),
  is_featured TINYINT(1) DEFAULT 0,
  is_published TINYINT(1) DEFAULT 1,
  published_at DATETIME,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS research (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(500) NOT NULL,
  category VARCHAR(100),
  description LONGTEXT,
  image VARCHAR(500),
  pdf_file VARCHAR(500),
  external_link VARCHAR(500),
  authors VARCHAR(500),
  research_date DATE,
  is_published TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(300) NOT NULL,
  faculty VARCHAR(300),
  logo VARCHAR(500),
  description LONGTEXT,
  head_of_dept VARCHAR(200),
  courses TEXT,
  programs TEXT,
  slug VARCHAR(300),
  display_order INT DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS faculty_members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(300) NOT NULL,
  designation VARCHAR(300),
  department_id INT,
  qualification VARCHAR(500),
  experience VARCHAR(200),
  photo VARCHAR(500),
  email VARCHAR(200),
  phone VARCHAR(50),
  office VARCHAR(200),
  facebook VARCHAR(500),
  linkedin VARCHAR(500),
  display_order INT DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS gallery (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(300),
  image VARCHAR(500) NOT NULL,
  album VARCHAR(200) DEFAULT 'General',
  category VARCHAR(200),
  display_order INT DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(500) NOT NULL,
  description LONGTEXT,
  banner VARCHAR(500),
  venue VARCHAR(300),
  event_date DATE,
  event_time TIME,
  registration_link VARCHAR(500),
  is_published TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS notices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(500) NOT NULL,
  content TEXT,
  attachment VARCHAR(500),
  is_published TINYINT(1) DEFAULT 1,
  is_pinned TINYINT(1) DEFAULT 0,
  expires_at DATETIME,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS downloads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(300) NOT NULL,
  category ENUM('prospectus','form','timetable','admission_form','rules','regulations','other') DEFAULT 'other',
  file_path VARCHAR(500),
  is_active TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS achievements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(500) NOT NULL,
  description TEXT,
  image VARCHAR(500),
  date DATE,
  is_published TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS visitors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ip_address VARCHAR(50),
  page VARCHAR(300),
  visited_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS feature_boxes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  icon VARCHAR(100),
  title VARCHAR(200),
  description TEXT,
  display_order INT DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1
);

INSERT INTO feature_boxes (icon,title,description,display_order) VALUES
('graduation-cap','Quality Education','Internationally-aligned, HEC-recognized programs.',1),
('flask','Applied Research','Research that responds to real problems.',2),
('users','Inclusive Community','A diverse student body from across Punjab.',3),
('heart','Service & Ethics','Graduates equipped to lead with integrity.',4);
