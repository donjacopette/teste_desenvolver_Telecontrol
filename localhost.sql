-- phpMyAdmin SQL Dump
-- version 4.0.4.2
-- http://www.phpmyadmin.net
--
-- Máquina: localhost
-- Data de Criação: 14-Ago-2025 às 02:41
-- Versão do servidor: 5.6.13
-- versão do PHP: 5.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de Dados: `teste`
--
CREATE DATABASE IF NOT EXISTS `teste` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `teste`;

-- --------------------------------------------------------

--
-- Estrutura da tabela `clientes`
--

CREATE TABLE IF NOT EXISTS `clientes` (
  `id_cliente` int(11) NOT NULL AUTO_INCREMENT,
  `nome_cliente` varchar(50) NOT NULL,
  `senha` varchar(50) NOT NULL,
  `cpf` varchar(50) NOT NULL,
  `endereco` varchar(50) NOT NULL,
  `token_login` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_cliente`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Extraindo dados da tabela `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nome_cliente`, `senha`, `cpf`, `endereco`, `token_login`) VALUES
(1, 'joao', '123', '42416708813', 'altino almeida', '932764231e045968195fe75da414a02d19cc26a17e6f2c346761368e708570ce'),
(2, 'alison', '123', '621584', '', NULL),
(3, 'ianara', '123', '26458199821', 'altino almeida', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `ordem_servico`
--

CREATE TABLE IF NOT EXISTS `ordem_servico` (
  `numero_ordem` int(11) NOT NULL AUTO_INCREMENT,
  `data_abertura` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `produto` varchar(50) NOT NULL,
  `nome_consumidor` varchar(50) NOT NULL,
  `cpf_consumidor` varchar(50) NOT NULL,
  PRIMARY KEY (`numero_ordem`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Extraindo dados da tabela `ordem_servico`
--

INSERT INTO `ordem_servico` (`numero_ordem`, `data_abertura`, `produto`, `nome_consumidor`, `cpf_consumidor`) VALUES
(1, '2025-08-12 21:06:59', '768754876', 'joao', '42416708813'),
(2, '2025-08-12 21:11:13', '768754876', 'alison', '51151654'),
(3, '2025-08-12 21:17:00', '768754876', 'joao', '42416708813'),
(4, '2025-08-12 23:18:31', '768754876', 'Diego ', '43771234832');

-- --------------------------------------------------------

--
-- Estrutura da tabela `produtos`
--

CREATE TABLE IF NOT EXISTS `produtos` (
  `id_produto` int(11) NOT NULL AUTO_INCREMENT,
  `codigo_produto` varchar(50) NOT NULL,
  `descricao` varchar(50) NOT NULL,
  `status` varchar(10) NOT NULL,
  PRIMARY KEY (`id_produto`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Extraindo dados da tabela `produtos`
--

INSERT INTO `produtos` (`id_produto`, `codigo_produto`, `descricao`, `status`) VALUES
(1, '768754876', 'Furadeira', 'ok'),
(2, '76876876898', 'Notebook', 'ok');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
