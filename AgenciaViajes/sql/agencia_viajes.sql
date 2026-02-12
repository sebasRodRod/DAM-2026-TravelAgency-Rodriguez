-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-01-2026 a las 12:46:20
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `agencia_viajes`
--
CREATE DATABASE IF NOT EXISTS `agencia_viajes`;
USE `agencia_viajes`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$bOtZx/D4SzJ9ydfgo1T2ZukmQkGIJKKy5vRxB4vJrxRzto35Vie.q');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `viajes`
--

CREATE TABLE `viajes` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `start` date DEFAULT NULL,
  `end` date DEFAULT NULL,
  `price` double DEFAULT NULL,
  `featured` tinyint(1) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `AV_places` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `viajes`
--

INSERT INTO `viajes` (`id`, `title`, `description`, `start`, `end`, `price`, `featured`, `type`, `AV_places`, `image`) VALUES
(31, 'Viaje a Cancún', 'Vacaciones en Cancún con playas de arena blanca, aguas turquesas y resorts todo incluido. Ideal para relajarse, disfrutar del mar, la gastronomía local y realizar excursiones culturales a cenotes y ruinas mayas cercanas.', '2026-03-10', '2026-03-17', 899.99, 0, 'Playa', 25, 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&auto=format&fit=crop'),
(32, 'Escapada a la Montaña', 'Esta escapada a la montaña es perfecta para quienes desean desconectar del estrés diario y reconectar con la naturaleza. El viaje ofrece paisajes espectaculares, aire puro y rutas de senderismo adaptadas a diferentes niveles.', '2026-02-05', '2026-02-08', 320, 0, 'Aventura', 12, 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=800&auto=format&fit=crop'),
(33, 'Tour por Roma', 'Viaje cultural por Roma para descubrir monumentos históricos, arte y arquitectura únicos. Incluye visitas a lugares emblemáticos, paseos por la ciudad y la oportunidad de disfrutar de la auténtica gastronomía italiana.', '2026-04-01', '2026-04-07', 780.5, 1, 'Cultural', 20, 'https://images.pexels.com/photos/2064827/pexels-photo-2064827.jpeg'),
(34, 'Safari en Kenia', 'Vive una experiencia irrepetible con este safari en Kenia, diseñado para los amantes de la aventura y la naturaleza salvaje. Durante el viaje recorrerás reservas naturales donde podrás observar animales emblemáticos como leones, elefantes y mucho más.', '2026-06-15', '2026-06-25', 2450, 1, 'Aventura', 10, 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=800&auto=format&fit=crop'),
(35, 'Crucero por el Caribe', 'Embárcate en un espectacular crucero por el Caribe y disfruta de la comodidad de viajar visitando varios destinos sin cambiar de alojamiento. A bordo encontrarás una amplia oferta gastronómica, entretenimiento diario, piscinas y todo tipo de actividades.', '2026-05-05', '2026-05-12', 1200, 0, 'Crucero', 50, 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?w=800&auto=format&fit=crop'),
(36, 'Fin de Semana Rural', 'Escápate durante unos días a un entorno rural y disfruta de la tranquilidad del campo. Este fin de semana rural ofrece alojamiento acogedor, paisajes naturales y un ambiente perfecto para el descanso.', '2026-01-20', '2026-01-22', 180, 0, 'Relax', 8, 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=800&auto=format&fit=crop'),
(37, 'Viaje a París', 'Descubre París, una ciudad que combina romanticismo, arte y cultura como ninguna otra. Durante este viaje podrás visitar lugares emblemáticos como la Torre Eiffel, el Louvre, Montmartre y Notre Dame.', '2026-04-14', '2026-04-20', 950, 1, 'Cultural', 18, 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&auto=format&fit=crop'),
(38, 'Buceo en Maldivas', 'Explora uno de los destinos más espectaculares del mundo con este viaje de buceo en Maldivas. Sumérgete en aguas cristalinas repletas de arrecifes de coral y vida marina exótica.', '2026-07-01', '2026-07-08', 2100, 1, 'Aventura', 6, 'https://images.unsplash.com/photo-1506953823976-52e1fdc0149a?w=800&auto=format&fit=crop'),
(39, 'Ruta del Vino', 'Un viaje diseñado para los amantes del vino y la gastronomía. La Ruta del Vino te permitirá visitar bodegas seleccionadas, participar en catas guiadas y conocer de cerca los procesos de elaboración del vino.', '2026-03-18', '2026-03-21', 400, 0, 'Gastronómico', 15, 'https://images.unsplash.com/photo-1510626176961-4b57d4fbad03?w=800&auto=format&fit=crop'),
(40, 'Viaje Espiritual a India', 'Este viaje espiritual a India está pensado para quienes buscan bienestar interior y crecimiento personal. Incluye sesiones de yoga, meditación y visitas a lugares sagrados, todo ello en un entorno cultural profundamente inspirador.', '2026-08-10', '2026-08-22', 1600, 0, 'Bienestar', 14, 'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?w=800&auto=format&fit=crop'),
(41, 'City Break Londres', 'Una escapada urbana perfecta para conocer Londres en pocos días. El viaje permite descubrir sus principales atractivos como el Big Ben, el Palacio de Buckingham, Camden y sus museos de fama mundial.', '2026-02-12', '2026-02-15', 520, 0, 'Urbano', 22, 'https://images.unsplash.com/photo-1488747279002-c8523379faaa?w=800&auto=format&fit=crop'),
(42, 'Aventura en Patagonia', 'Descubre la inmensidad de la Patagonia con este viaje de aventura pensado para los amantes de la naturaleza y el trekking. Explora glaciares, montañas y paisajes de gran belleza natural.', '2026-11-05', '2026-11-15', 2300, 1, 'Aventura', 10, 'https://images.pexels.com/photos/1684166/pexels-photo-1684166.jpeg'),
(43, 'Viaje Familiar a Disney', 'Un viaje mágico diseñado para toda la familia. Disfruta de los parques temáticos de Disney, espectáculos, atracciones y experiencias inolvidables para niños y adultos. Todo está pensado para crear recuerdos únicos en un entorno seguro y lleno de fantasía.', '2026-06-01', '2026-06-07', 1750, 1, 'Familiar', 30, 'https://images.unsplash.com/photo-1534447677768-be436bb09401?w=800&auto=format&fit=crop'),
(44, 'Surf en Portugal', 'Vive una experiencia deportiva y divertida con este viaje de surf en Portugal. Incluye clases para todos los niveles, playas de gran calidad y un ambiente relajado y juvenil. Además del surf, podrás disfrutar de la gastronomía local y del encanto costero.', '2026-09-10', '2026-09-17', 690, 0, 'Deportivo', 16, 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&auto=format&fit=crop'),
(45, 'Relax en Bali', 'Este viaje a Bali está enfocado en el descanso, el bienestar y la conexión con la cultura oriental. Disfruta de playas exóticas, templos tradicionales, spas y naturaleza exuberante. Un destino perfecto para desconectar y recargar energías.', '2026-10-01', '2026-10-10', 1850, 1, 'Relax', 12, 'https://images.unsplash.com/photo-1552733407-5d5c46c3bb3b?w=800&auto=format&fit=crop'),
(46, 'El motor de Daikoku', 'Descubre la vibrante vida nocturna de Daikoku, un punto de encuentro emblemático para los amantes del motor y la cultura urbana japonesa. Este viaje ofrece una experiencia diferente, combinando coches espectaculares con el increíble ambiente nocturno.', '2026-05-11', '2026-05-17', 1700, 1, 'Actividad nocturna', 12, 'https://media-cdn.tripadvisor.com/media/attractions-splice-spp-674x446/15/4f/c8/78.jpg'),
(47, 'Cielo Nórdico', 'Disfruta de un fin de semana de acampada en la nieve, una experiencia inigualable con gran posibilidad de ver una Aurora Boreal.', '2026-01-23', '2026-01-31', 1599, 1, 'Relax', 7, '../assets/images/auroras.jpeg');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indices de la tabla `viajes`
--
ALTER TABLE `viajes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `viajes`
--
ALTER TABLE `viajes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
