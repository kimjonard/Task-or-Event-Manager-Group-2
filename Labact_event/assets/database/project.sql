
CREATE DATABASE IF NOT EXISTS event_manager_db;

USE event_manager_db;

CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    location VARCHAR(150) NOT NULL,
    organizer_email VARCHAR(150) NOT NULL,
    status ENUM(
        'Upcoming',
        'Ongoing',
        'Completed',
        'Cancelled'
    ) NOT NULL DEFAULT 'Upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO events
(event_title, description, event_date, start_time,
 location, organizer_email, status)
VALUES
(
    'Avengers Doomsday Movie Premier',
    'A event showcasing the movie together with the casts.',
    '2026-12-15',
    '08:00:00',
    'SM Nuvali',
    'marvelcinemas@example.com',
    'Upcoming'
),
(
    '2027 New-Year Countdown',
    'An activity gathering to welcome new year.',
    '2027-01-01',
    '07:30:00',
    'Cabuyao Athlete Basic School',
    'cysdo@example.com',
    'Upcoming'
),
(
    'CCS AI-Introduction Technology Seminar',
    'A seminar introducing students to Artificial Intelligence and computer technologies.',
    '2026-11-20',
    '09:00:00',
    'Computer Laboratory 6',
    'pncedu@example.com',
    'Completed'
);
