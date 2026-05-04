-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 11, 2022 at 07:22 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `estudycorner_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminassign`
--

CREATE TABLE `adminassign` (
  `uploadid` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(300) NOT NULL,
  `userid` varchar(100) NOT NULL,
  `filename` varchar(100) NOT NULL,
  `upload_dt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `adminassign`
--

INSERT INTO `adminassign` (`uploadid`, `title`, `description`, `userid`, `filename`, `upload_dt`) VALUES
(1, '', 'complete it', '', '0909090920222022_1662707166_aaf16b30fd220c94e248.jpg', '2022-09-09 07:06:06'),
(2, '', 'task', '', '0909090920222022_1662707208_44cb12cab513adbd5fff.jpeg', '2022-09-09 07:06:48'),
(3, 'Android', 'read it', 'drishti@gmail.com', '0909090920222022_1662712699_e9dc3fe14e7985757472.jpg', '2022-09-09 08:38:19');

-- --------------------------------------------------------

--
-- Table structure for table `enquiry`
--

CREATE TABLE `enquiry` (
  `enquiryid` int(11) NOT NULL,
  `name` varchar(60) NOT NULL,
  `emailid` varchar(150) NOT NULL,
  `mobileno` varchar(20) NOT NULL,
  `message` varchar(500) NOT NULL,
  `enquiry_dt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `enquiry`
--

INSERT INTO `enquiry` (`enquiryid`, `name`, `emailid`, `mobileno`, `message`, `enquiry_dt`) VALUES
(1, 'drishti', 'drishti@gmail.com', '9898989899', 'hii', '2022-09-06 07:55:31'),
(2, 'Divya Mishra', 'divya23@gmail.com', '9823452853', 'Hii!', '2022-09-07 16:30:33'),
(3, 'Divya Mishra', 'divya23@gmail.com', '9823452853', 'Hii!', '2022-09-07 16:30:46'),
(4, 'Anshika Singh', 'anshika@gmail.com', '934156297', 'Hello!', '2022-09-07 16:31:24');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedbackid` int(11) NOT NULL,
  `topic` varchar(100) NOT NULL,
  `massage` varchar(300) NOT NULL,
  `userid` varchar(100) NOT NULL,
  `feedback_dt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedbackid`, `topic`, `massage`, `userid`, `feedback_dt`) VALUES
(1, 'about class', 'good', 'drishti@gmail.com', '2022-09-06 07:52:04'),
(2, 'php', 'vklknlk,bkj', 'drishti@gmail.com', '2022-09-07 18:44:54'),
(3, 'Python', 'python is a very simple language.', 'swati@gmail.com', '2022-09-09 03:24:44'),
(4, '.Net', '.Net is a free, cross-platform.', 'swati@gmail.com', '2022-09-09 03:26:14'),
(5, 'Java', 'Java is a high-level language.', 'swati@gmail.com', '2022-09-09 03:27:04'),
(6, 'PHP', 'hii', 'swati@gmail.com', '2022-09-10 17:54:51');

-- --------------------------------------------------------

--
-- Table structure for table `forgetpassword`
--

CREATE TABLE `forgetpassword` (
  `forgetid` int(11) NOT NULL,
  `userid` varchar(100) NOT NULL,
  `code` int(11) NOT NULL,
  `isused` tinyint(1) NOT NULL,
  `date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `forgetpassword`
--

INSERT INTO `forgetpassword` (`forgetid`, `userid`, `code`, `isused`, `date_time`) VALUES
(1, 'drishtisinghrajpoot8960@gmail.com', 7275, 0, '2022-09-11 04:23:59'),
(2, 'drishtisinghrajpoot8960@gmail.com', 8266, 0, '2022-09-11 04:25:47'),
(3, 'drishtisinghrajpoot8960@gmail.com', 8347, 0, '2022-09-11 04:48:29'),
(4, 'drishtisinghrajpoot8960@gmail.com', 7699, 0, '2022-09-11 04:48:32');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `userid` varchar(150) NOT NULL,
  `pass` varchar(500) NOT NULL,
  `utype` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`userid`, `pass`, `utype`) VALUES
('admin@gmail.com', 'b590189582d8cb2d0e4db3fc8573cb6a35347aedee60ff4ec8f56f9db2d78d1523d020da88ba5c2d472ddd7cf4cb8f1275f020e5dbcac8d43f0bdbea9860195e9489453e4d44b4026de233ebced7524ce3183bc5', 'ADMIN'),
('drishti67@gmail.com', '9df117dcaa737aa078b4f060a90bb369a581e6f8bd9282de66cc28ea0288afa65ea19954e1ef19fc34e5c20ec3c95aaaad03729e9c9038e9c37b860e528304100bda53ead20f86eab9e0fbef51fdcc355d3bd6fa2065df', 'STUDENT'),
('drishti@gmail.com', '5229f9fbf80c8f074ec511a9af57bc51282b31fec2a079bcbb732eabd35f5f461a61bb791de8d8319032a1d397915db95eb9b714fc4439fa22fed020d0e9ce9213fbc6cb2ad765aa3904572f1307566ad57add', 'STUDENT'),
('drishtisinghrajpoot8960@gmail.com', 'eb139264f37b9741c68af14fe5570a2f1f315c8e9e2de7c27f60cb3f2b716450769d414660efb92d89ae95051e9250aac39540c8eef2b92e13298caebbccf5b6924e5d8a3f2600c8c007b8f916f345217b6570e25ab74b', 'STUDENT'),
('swati@gmail.com', '8c6518f21736aac94d3010d0cc07118f2425fd6a6fe25069771967aa46f17d1c7ebe32258a7ed6c0feedad783d1b0783b5c368e1e31607ad15fcdca14953563400ddded57f593cbf7374243995eacbd37ea73bfce2', 'STUDENT');

-- --------------------------------------------------------

--
-- Table structure for table `notification`
--

CREATE TABLE `notification` (
  `notificationid` int(11) NOT NULL,
  `message` varchar(300) NOT NULL,
  `notification_dt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `notification`
--

INSERT INTO `notification` (`notificationid`, `message`, `notification_dt`) VALUES
(2, 'complete your task .', '2022-09-08 09:04:57');

-- --------------------------------------------------------

--
-- Table structure for table `student_master`
--

CREATE TABLE `student_master` (
  `name` varchar(60) NOT NULL,
  `gender` varchar(15) NOT NULL,
  `course` varchar(100) NOT NULL,
  `year` varchar(50) NOT NULL,
  `college` varchar(150) NOT NULL,
  `photo` varchar(200) NOT NULL,
  `emailid` varchar(150) NOT NULL,
  `contactno` varchar(200) NOT NULL,
  `pass` varchar(350) NOT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `student_master`
--

INSERT INTO `student_master` (`name`, `gender`, `course`, `year`, `college`, `photo`, `emailid`, `contactno`, `pass`, `reg_date`) VALUES
('$this->name', '$this->gender', '$this->course', '$this->year', '$this->college', '$this->photo', '$this->emailid', '$this->contactno', '$this->pass', '2022-09-08 15:44:33'),
('Drishti Singh', 'Female', 'Diploma', '3rd Year', 'GGP Amethi', '0808090920222022_1662652006_5b409fbb9a06ea10df8f.jpeg', 'drishti67@gmail.com', '8960134152', '9df117dcaa737aa078b4f060a90bb369a581e6f8bd9282de66cc28ea0288afa65ea19954e1ef19fc34e5c20ec3c95aaaad03729e9c9038e9c37b860e528304100bda53ead20f86eab9e0fbef51fdcc355d3bd6fa2065df', '2022-09-08 15:46:46'),
('drishti singh', 'female', 'Diploma', '3rd Year', 'ggp amethi', '0606090920222022_1662450551_7b59a2e6d15238cb1f31.jpeg', 'drishti@gmail.com', '', '1fc8afffa727b4cef2938785b821d2473ea230355b68de68311fc607f66830f8513e2c271ed6a3f8da39f8304fcf61be78af16b593c0288c28d4882821de9f9e49df5bd6c0c6cf93b469d8fde4a6ee5fe85a24', '2022-09-06 07:52:56'),
('Drishti Singh', 'Female', 'Diploma', '3rd Year', 'GGP Amethi', '1010090920222022_1662819597_2116ed2ba82c0389f8d6.png', 'drishtisinghrajpoot8960@gmail.com', '8960134152', 'eb139264f37b9741c68af14fe5570a2f1f315c8e9e2de7c27f60cb3f2b716450769d414660efb92d89ae95051e9250aac39540c8eef2b92e13298caebbccf5b6924e5d8a3f2600c8c007b8f916f345217b6570e25ab74b', '2022-09-10 14:19:57'),
('Swati Singh', 'Female', 'BBA', '4th Year', 'SICS', '0808090920222022_1662652122_904dd9e612253c2a7e6a.jpeg', 'swati@gmail.com', '8945261741', '8c6518f21736aac94d3010d0cc07118f2425fd6a6fe25069771967aa46f17d1c7ebe32258a7ed6c0feedad783d1b0783b5c368e1e31607ad15fcdca14953563400ddded57f593cbf7374243995eacbd37ea73bfce2', '2022-09-08 15:48:42');

-- --------------------------------------------------------

--
-- Table structure for table `studymaterial`
--

CREATE TABLE `studymaterial` (
  `materialid` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(300) NOT NULL,
  `filename` varchar(150) NOT NULL,
  `upload_dt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `subject` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `studymaterial`
--

INSERT INTO `studymaterial` (`materialid`, `title`, `description`, `filename`, `upload_dt`, `subject`) VALUES
(7, 'java is a server side language.', 'hii!', '0808090920222022_1662650171_fc7340270510e690baef.jpeg', '2022-09-08 15:16:11', 'java'),
(8, '.net is a very simple', 'hello!', '0808090920222022_1662650220_5925e52c1a871654fd06.jpeg', '2022-09-08 15:17:00', '.net'),
(9, 'What is Java?', 'Java is a High-Level Language.', '0808090920222022_1662694247_45f3f548fe9428555bbe.jpeg', '2022-09-09 03:30:47', 'Java'),
(10, 'What is Python?', 'Python is general-purpose language.', '0808090920222022_1662694350_9d3983316a0749d4c147.jpeg', '2022-09-09 03:32:30', 'Python'),
(11, 'What is .NET', '.NET is a free class-platform.', '0808090920222022_1662694397_4c9c2d6d517d04944646.jpeg', '2022-09-09 03:33:17', '.NET');

-- --------------------------------------------------------

--
-- Table structure for table `upload`
--

CREATE TABLE `upload` (
  `uploadid` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` varchar(300) NOT NULL,
  `userid` varchar(100) NOT NULL,
  `filename` varchar(100) NOT NULL,
  `upload_dt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `upload`
--

INSERT INTO `upload` (`uploadid`, `title`, `description`, `userid`, `filename`, `upload_dt`) VALUES
(1, 'c', 'task of c', 'drishti@gmail.com', '0606090920222022_1662450675_96294550a6e35e4fe995.jpg', '2022-09-06 07:51:15'),
(2, 'Python', 'Python is a very simple Language.', 'swati@gmail.com', '0808090920222022_1662693729_98a578edd4998da53247.jpeg', '2022-09-09 03:22:09'),
(3, 'Android', 'Android most important Language.', 'swati@gmail.com', '0808090920222022_1662693805_50813a84854561eacf80.jpeg', '2022-09-09 03:23:25'),
(4, 'Java', 'Java is a server side Language.', 'swati@gmail.com', '0808090920222022_1662693845_222d5d0d272a01a34ccc.jpeg', '2022-09-09 03:24:05'),
(5, '', '', '', '0909090920222022_1662706102_12c15a5733914ca017f8.jpg', '2022-09-09 06:48:22'),
(6, '', '', '', '0909090920222022_1662706210_ccb03c2f19d20d69d66e.jpg', '2022-09-09 06:50:10'),
(7, '', '', '', '0909090920222022_1662706450_35cfeafe26a996c47fd7.jpg', '2022-09-09 06:54:10'),
(8, 'Python', 'hello', 'swati@gmail.com', '1010090920222022_1662832476_0aaee3d12933420b26b5.png', '2022-09-10 17:54:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminassign`
--
ALTER TABLE `adminassign`
  ADD PRIMARY KEY (`uploadid`);

--
-- Indexes for table `enquiry`
--
ALTER TABLE `enquiry`
  ADD PRIMARY KEY (`enquiryid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedbackid`);

--
-- Indexes for table `forgetpassword`
--
ALTER TABLE `forgetpassword`
  ADD PRIMARY KEY (`forgetid`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`userid`);

--
-- Indexes for table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`notificationid`);

--
-- Indexes for table `student_master`
--
ALTER TABLE `student_master`
  ADD PRIMARY KEY (`emailid`);

--
-- Indexes for table `studymaterial`
--
ALTER TABLE `studymaterial`
  ADD PRIMARY KEY (`materialid`);

--
-- Indexes for table `upload`
--
ALTER TABLE `upload`
  ADD PRIMARY KEY (`uploadid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminassign`
--
ALTER TABLE `adminassign`
  MODIFY `uploadid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `enquiry`
--
ALTER TABLE `enquiry`
  MODIFY `enquiryid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedbackid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `forgetpassword`
--
ALTER TABLE `forgetpassword`
  MODIFY `forgetid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `notification`
--
ALTER TABLE `notification`
  MODIFY `notificationid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `studymaterial`
--
ALTER TABLE `studymaterial`
  MODIFY `materialid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `upload`
--
ALTER TABLE `upload`
  MODIFY `uploadid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
