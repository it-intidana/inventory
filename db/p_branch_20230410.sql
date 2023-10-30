/*
SQLyog Ultimate v12.5.1 (64 bit)
MySQL - 5.5.62-cll : Database - bankinti_ibi
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`bankinti_ibi` /*!40100 DEFAULT CHARACTER SET latin1 */;

USE `bankinti_ibi`;

/*Table structure for table `p_branch` */

DROP TABLE IF EXISTS `p_branch`;

CREATE TABLE `p_branch` (
  `pb_brncd` char(6) NOT NULL,
  `pb_brnnm` varchar(50) NOT NULL,
  `pb_address` varchar(110) NOT NULL,
  `pb_ctrlbrncd` varchar(100) NOT NULL,
  `pb_target` double(16,2) DEFAULT NULL,
  `pb_useride` varchar(10) NOT NULL,
  `pb_updatedte` datetime DEFAULT NULL,
  PRIMARY KEY (`pb_brncd`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `p_branch` */

insert  into `p_branch`(`pb_brncd`,`pb_brnnm`,`pb_address`,`pb_ctrlbrncd`,`pb_target`,`pb_useride`,`pb_updatedte`) values 
('001','KANTOR PUSAT','Jl. Tiang Bendera II No. 92,Jakarta Barat 11230','ALL',8475178000.00,'SYSTEM','2017-06-06 13:21:36'),
('001_1','Komersil - 1 (Rudy)','Jl. Tiang Bendera II No. 92,Jakarta Barat 11230','',NULL,'',NULL),
('001_2','Komersil - 2 (Jerry)','Jl. Tiang Bendera II No. 92,Jakarta Barat 11230','',NULL,'',NULL),
('001_3','Komersil - 3 (Armed)','Jl. Tiang Bendera II No. 92,Jakarta Barat 11230','',NULL,'',NULL),
('001_6','Komersil - 6 (Petrus)','','',NULL,'',NULL),
('002','KC FATMAWATI','Jl. Fatmawati No. 8A, Gandaria Selatan,Cilandak, Jakarta Selatan - 12420','',25100000.00,'SYSTEM','2017-06-06 13:21:36'),
('002_1','KK CIPULIR','','',NULL,'',NULL),
('003','KC CABANG MATRAMAN','Rukan Mitra Matraman, JI. Matraman Raya No. 148, Blok A2, No. 8, Jakarta Timur - 13150','',0.00,'SYSTEM','2017-06-06 13:21:36'),
('004','KC TANGERANG','Jl. MH Thamrin No. 8C-D, Kel. Panunggangan, Kec. Pinang, Kota Tangerang - 15143','',0.00,'SYSTEM','2017-06-06 13:21:36'),
('004_1','KK CIMONE','','',NULL,'',NULL),
('005','KC CIBINONG','Jl. Raya Tegar Beriman Ruko Cibinong City Center Blok A, No. 32, Bogor - 16916','',0.00,'SYSTEM','2017-06-06 13:21:36'),
('006','KC BEKASI - KALIMALANG','JI. Inspeksi Kalimalang Ruko Hexa Green Blok A4, Jatimulya Bekasi - 17510','',0.00,'SYSTEM','2017-06-06 13:21:36'),
('007','KC PANTAI INDAH KAPUK','Jl. Pantai Indah Utara 2 No. 8 - CR Metro Broadway - The Gallery, Jakarta Utara - 14460','',0.00,'SYSTEM','2017-06-06 13:21:36'),
('007_1','Komersil - 4 (PIK)','Jl. Pantai Indah Utara 2 No. 8 - CR Metro Broadway - The Gallery, Jakarta Utara - 14460','',NULL,'',NULL),
('008','KC BEKASI - AHMAD YANI','Ruko Bekasi Mas Blok D No. 1 Jl. Jendral Ahmad Yani, Bekasi - 17141','',0.00,'SYSTEM','2017-06-06 13:21:36');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
