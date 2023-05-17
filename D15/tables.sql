CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `token` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'jsmith', '$2y$10$M/VJYIsR08wAHf3wzOmkqODtmxl6mwyF6FQ.ShavC.715AezDugwe'),
(2, 'jenniferp', '$2y$10$OMIo6IuC2AMwLpylya7HJu.M5HVE8md9Xp.Qn18P1aGTD72g77IMS'),
(3, 'davidc', '$2y$10$0Yt5c1QSF0UNvqaK5Y6QQORXqi2uSoyUOwyeyG86Zov3bEmoES0QS');
