-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 08, 2025 at 11:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pozoriste`
--

-- --------------------------------------------------------

--
-- Table structure for table `glumac`
--

CREATE TABLE `glumac` (
  `GlumacID` int(11) NOT NULL,
  `ImePrezime` varchar(30) NOT NULL,
  `Informacije` text NOT NULL,
  `Link` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `glumac`
--

INSERT INTO `glumac` (`GlumacID`, `ImePrezime`, `Informacije`, `Link`) VALUES
(1, 'Ljubiša Savanović', 'Ljubiša Savanović je talentovani glumac koji osvaja publiku autentičnošću i posvećenošću svakom liku koji tumači. Rođen i odrastao u srcu Srbije, Ljubiša je karijeru započeo na lokalnim pozorišnim daskama, gde je brzo skrenuo pažnju svojim snažnim emotivnim nastupima. ', 'https://sr.wikipedia.org/wiki/Ljubiša_Savanović#:~:text=radio%20je%20i%20kao%20umjetnički,Meso”%20i%20“Kosti”.'),
(3, 'Boris Šavija', 'Boris Šavija je glumac prepoznatljiv po svojoj svestranosti i dubokom razumevanju likova koje tumači. Rođen u Srbiji, Boris je svoju glumačku karijeru gradio kroz dugogodišnje iskustvo na pozorišnim daskama, a svoj talenat je brzo prepoznao i širi auditorijum kroz film i televiziju. Poznat po sposobnosti da prepozna i iznese suštinske karakteristike likova, Boris je majstor za stvaranje likova koji ostavljaju dubok utisak na publiku.', 'https://sr.wikipedia.org/wiki/Борис_Шавија'),
(4, 'Sladjana Zrnić', 'Slađan Zrnić je glumac čija strast prema umetnosti i prirodna harizma čine svakog lika koji tumači nezaboravnim. Rođen u Srbiji, Slađan je svoju glumačku karijeru započeo u pozorištu, gde je izgradio reputaciju zbog svoje snažne fizičke prisutnosti i emotivnog intenziteta. Njegovi nastupi na pozorišnim daskama i u filmovima donose bogatstvo likova, kroz koje Slađan pokazuje širok spektar glumačkih sposobnosti.', 'https://sr.wikipedia.org/sr-el/Слађана_Зрнић'),
(5, 'Željko Erkić', 'Željko Erkić je glumac prepoznatljiv po svojoj svestranosti i dubokom razumevanju likova koje tumači. Rođen u Srbiji, Željko je svoju glumačku karijeru gradio kroz dugogodišnje iskustvo na pozorišnim daskama, a svoj talenat je brzo prepoznao i širi auditorijum kroz film i televiziju.', 'https://sr.wikipedia.org/sr-el/Жељко_Еркић');

-- --------------------------------------------------------

--
-- Table structure for table `kartice`
--

CREATE TABLE `kartice` (
  `KarticaID` int(10) NOT NULL,
  `KorisnikID` int(10) NOT NULL,
  `BrojKartice` varchar(20) NOT NULL,
  `DatumVazenja` int(10) NOT NULL,
  `CVC` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kartice`
--

INSERT INTO `kartice` (`KarticaID`, `KorisnikID`, `BrojKartice`, `DatumVazenja`, `CVC`) VALUES
(25, 1, '1234 5345 1233 5162', 12, 3321);

-- --------------------------------------------------------

--
-- Table structure for table `korisnik`
--

CREATE TABLE `korisnik` (
  `KorisnikID` int(11) NOT NULL,
  `KorisnickoIme` varchar(30) NOT NULL,
  `Email` varchar(40) NOT NULL,
  `Sifra` varchar(20) NOT NULL,
  `BrojTelefona` varchar(20) NOT NULL,
  `Aktivan` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `korisnik`
--

INSERT INTO `korisnik` (`KorisnikID`, `KorisnickoIme`, `Email`, `Sifra`, `BrojTelefona`, `Aktivan`) VALUES
(0, 'NULL', 'null@gmail.com', 'Tamodaleko03@', '065 000 000', 1),
(1, 'Aleksa03@', 'aleksa@gmail.com', 'Aleksa03@', '065 3049 222', 1);

-- --------------------------------------------------------

--
-- Table structure for table `predstava`
--

CREATE TABLE `predstava` (
  `PredstavaID` int(11) NOT NULL,
  `Naziv` varchar(60) NOT NULL,
  `DatumOdrzavanja` date NOT NULL,
  `Zanr` varchar(20) NOT NULL,
  `Sadrzaj` text NOT NULL,
  `VrijemeOdrzavanja` time NOT NULL,
  `Sala` varchar(20) NOT NULL,
  `Cijena` int(20) NOT NULL,
  `Glumci` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `predstava`
--

INSERT INTO `predstava` (`PredstavaID`, `Naziv`, `DatumOdrzavanja`, `Zanr`, `Sadrzaj`, `VrijemeOdrzavanja`, `Sala`, `Cijena`, `Glumci`) VALUES
(1, 'Celo telo tu me boli', '2025-02-13', 'Komedija', 'U malom banjskom lečilištu, gde se svakodnevno leče reuma, bolovi u kičmi i ljubavne jade, osoblje i pacijenti imaju svoje ustaljene rituale. Međutim, sve se menja kada se pojavi misteriozni pacijent sa \"neodređenim bolovima\" i još neodređenijim namerama.\r\n\r\nDok doktori pokušavaju da odgonetnu da li je zaista bolestan ili samo traži način da besplatno ostane u banji, bolničko osoblje upada u niz urnebesnih situacija – od pogrešnih dijagnoza i alternativnih metoda lečenja, do zamene medicinskih kartona i nepredviđenih romansi.', '21:00:00', 'S1', 1600, 'Nina Janković, Andrija Milošević, Branka Katić'),
(2, 'Bračno savjetovanje', '2025-02-06', 'Tragedija', 'U uglednom bračnom savetovalištu, gde terapeuti tvrde da imaju rešenje za svaki problem, dolazi do haotičnog zapleta kada se na isto savetovanje slučajno prijave tri para – svaki sa svojim tajnama, sumnjama i potpuno različitim očekivanjima.\r\n\r\nDok psiholog pokušava da uspostavi red i pruži profesionalnu pomoć, nesporazumi i pogrešne interpretacije dovode do urnebesnih situacija.', '22:00:00', 'S2', 3000, 'Miljka Brdjanin'),
(3, 'Zoro', '2025-03-20', 'Lutkarska', 'U malom, uspavanom selu, gde moćnici vladaju čvrstom rukom, pojavljuje se tajanstveni junak sa crnom maskom i neuhvatljivim osmehom – Zoro! Dok pohlepni guverner ugnjetava narod i pokušava da uguši svaku nadu, neustrašivi zaštitnik pravednosti dolazi da ispravi nepravdu i vrati pravdu onima kojima pripada.\r\n\r\nKroz dinamične borbe, duhovite dijaloge i spektakularne mačevalačke veštine, Zoro nadmudruje stražare, spašava nevine i ostavlja svoj prepoznatljivi znak – slovo \"Z\".', '12:00:00', 'S3', 2000, ''),
(4, 'Edeova', '2025-04-01', 'Tragedija', 'U malom, naizgled običnom gradu, gde se svakodnevica odvija po ustaljenim pravilima, pojavljuje se neobičan čovek – Ede. Njegov dolazak unosi pometnju među sugrađane, jer on ne vidi svet onako kako ga vide ostali. Dok drugi jure za rutinom i normama, Ede sve posmatra drugačije – sa radoznalošću, humorom i detinjom iskrenošću.\r\n\r\nKroz niz komičnih i dirljivih situacija, Ede svojom neobičnom logikom razotkriva skrivene istine, preispituje odnose među ljudima i dovodi do promena koje niko nije očekivao.', '18:20:00', 'S2', 2000, 'Branka Katić, Goran Jevtić, Aleksandar Srećković Kubura, Tihomir Stanić'),
(41, 'Pidžama za šestoro', '2025-06-05', 'Tragedija', '', '00:00:00', 'S3', 12000, 'Miljka Brdjanin, Srele, Mile');

-- --------------------------------------------------------

--
-- Table structure for table `radnik`
--

CREATE TABLE `radnik` (
  `RadnikID` int(11) NOT NULL,
  `KorisnickoIme` varchar(20) NOT NULL,
  `Admin` tinyint(1) NOT NULL,
  `Sifra` varchar(30) NOT NULL,
  `Email` varchar(60) NOT NULL,
  `BrojTelefona` varchar(20) NOT NULL,
  `Aktivan` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `radnik`
--

INSERT INTO `radnik` (`RadnikID`, `KorisnickoIme`, `Admin`, `Sifra`, `Email`, `BrojTelefona`, `Aktivan`) VALUES
(1, 'Petar03@', 0, 'Petar03@', 'petar@gmail.com', '065 0252 914', 1),
(2, 'Admin03@', 1, 'Admin03@', 'milos03@gmail.com', '065 022 914', 1);

-- --------------------------------------------------------

--
-- Table structure for table `rezervacija`
--

CREATE TABLE `rezervacija` (
  `RezervacijaID` int(11) NOT NULL,
  `PredstavaID` int(10) NOT NULL,
  `KorisnikID` int(10) NOT NULL,
  `Sjediste` varchar(20) NOT NULL,
  `NaIme` varchar(30) NOT NULL,
  `Kupljena` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rezervacija`
--

INSERT INTO `rezervacija` (`RezervacijaID`, `PredstavaID`, `KorisnikID`, `Sjediste`, `NaIme`, `Kupljena`) VALUES
(196, 3, 0, 'B2', 'Maja', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `glumac`
--
ALTER TABLE `glumac`
  ADD PRIMARY KEY (`GlumacID`);

--
-- Indexes for table `kartice`
--
ALTER TABLE `kartice`
  ADD PRIMARY KEY (`KarticaID`);

--
-- Indexes for table `korisnik`
--
ALTER TABLE `korisnik`
  ADD PRIMARY KEY (`KorisnikID`);

--
-- Indexes for table `predstava`
--
ALTER TABLE `predstava`
  ADD PRIMARY KEY (`PredstavaID`);

--
-- Indexes for table `radnik`
--
ALTER TABLE `radnik`
  ADD PRIMARY KEY (`RadnikID`);

--
-- Indexes for table `rezervacija`
--
ALTER TABLE `rezervacija`
  ADD PRIMARY KEY (`RezervacijaID`),
  ADD UNIQUE KEY `Na ime` (`RezervacijaID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `glumac`
--
ALTER TABLE `glumac`
  MODIFY `GlumacID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `kartice`
--
ALTER TABLE `kartice`
  MODIFY `KarticaID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `korisnik`
--
ALTER TABLE `korisnik`
  MODIFY `KorisnikID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `predstava`
--
ALTER TABLE `predstava`
  MODIFY `PredstavaID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `radnik`
--
ALTER TABLE `radnik`
  MODIFY `RadnikID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `rezervacija`
--
ALTER TABLE `rezervacija`
  MODIFY `RezervacijaID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=197;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
