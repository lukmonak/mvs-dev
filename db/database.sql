CREATE TABLE IF NOT EXISTS `users` (
  `userid` int(4) NOT NULL,
  `password` varchar(55) DEFAULT NULL,
  `sname` varchar(36) DEFAULT NULL,
  `fname` varchar(36) DEFAULT NULL,
  `mname` varchar(36) DEFAULT NULL,
  `add1` varchar(128) DEFAULT NULL,
  `add2` varchar(128) DEFAULT NULL,
  `add3` varchar(128) DEFAULT NULL,
  `customernumber` varchar(16) NOT NULL,
  `usertypeid` int(11) DEFAULT NULL,
  `customercategoryid` int(4) NOT NULL,
  `phoneno` varchar(15) DEFAULT NULL,
  `email` varchar(35) DEFAULT NULL,
  `passporturl` varchar(125) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


CREATE TABLE IF NOT EXISTS `usertype` (
  `usertypeid` int(4) NOT NULL,
  `title` varchar(55) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

CREATE TABLE IF NOT EXISTS `product` (
  `productid` int(11) NOT NULL,
  `catagoryid` int(10) DEFAULT NULL,
  `name` varchar(126) NOT NULL,
  `brand` varchar(126) DEFAULT NULL,
  `desc` varchar(255) DEFAULT NULL,
  `qtysupplied` int(10) DEFAULT 0,
  `qtysold` int(11) DEFAULT 0,
  `buyprice` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sellprice` decimal(10,2) NOT NULL DEFAULT 0.00,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `pricesetby` varchar(16) DEFAULT NULL,
  `pricesetdate` datetime DEFAULT NULL,
  `pricemodifiedby` varchar(11) NOT NULL,
  `pricemodifieddate` datetime DEFAULT NULL,
  `lastupdatedby` varchar(36) DEFAULT NULL,
  `lastupdateddate` timestamp NULL DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `order` (
  `orderid` int(11) NOT NULL,
  `customerid` int(11) NOT NULL,
  `productid` int(11) NOT NULL,
  `invoiceno` varchar(16) DEFAULT NULL,
  `comment` varchar(32) DEFAULT NULL,
  `qty` int(11) NOT NULL,
  `sellprice` decimal(10,2) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT 0.00,
  `paymentstatus` int(1) DEFAULT 0,
  `entryby` varchar(36) NOT NULL,
  `entrydate` datetime NOT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


CREATE TABLE IF NOT EXISTS `customercategory` (
  `customercategoryid` int(4) NOT NULL,
  `customercategory` varchar(55) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


CREATE TABLE IF NOT EXISTS `productcategory` (
  `catid` int(4) NOT NULL,
  `catname` varchar(55) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


CREATE TABLE IF NOT EXISTS `balancesheet` (
  `cid` int(11) NOT NULL,
  `customerid` int(11) NOT NULL,
  `orderid` int,
  `particular` varchar(36) NOT NULL,
  `action_type` enum('dr','cr') DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT 0.00,
  `invoiceno` varchar(36) NOT NULL,
  `entryby` varchar(36) NOT NULL,
  `entrydate` datetime NOT NULL DEFAULT current_timestamp(),
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0,
  FOREIGN KET (orderid) REFERENCES order(orderid)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

CREATE TABLE IF NOT EXISTS `state` (
  `stateid` int(4) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `state` varchar(55) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

CREATE TABLE IF NOT EXISTS `deliveryfee` (
  `delid` int(4) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `lgaid` varchar(55) DEFAULT NULL,
  `deliveryadd` text DEFAULT NULL,
  `amount` varchar(55) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL

-- ALTER TABLE order ADD CONSTRAINT fff_ddd FOREIGN KEY (productid) REFERENCES product(productid);
CREATE TABLE IF NOT EXISTS `shipments` (
`shipmentid` INT(4) PRIMARY KEY AUTO_INCREMENT,
`orderid` INT(10) NOT NULL,
`shipmentdate` DATETIME,
`trackingnumber` VARCHAR(255),
`status` VARCHAR(50), -- Values: 'pending', 'shipped', 'delivered'
`entryby` varchar(36) DEFAULT NULL,
`entrydate` datetime DEFAULT NULL,
`modifyby` varchar(36) DEFAULT NULL,
`modifydate` datetime DEFAULT NULL,
`isDeleted` tinyint(1) DEFAULT NULL
-- FOREIGN KEY (`orderid`) REFERENCES order(`orderid`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


CREATE TABLE IF NOT EXISTS `comments` (
  `commentid` int(4) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `productid` int(4) DEFAULT NULL,
  `customerid` int(4) DEFAULT NULL,
  `comment` varchar(125) DEFAULT NULL,
  `rating` int(1) DEFAULT 0,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1


-- CONSTRAINT fk_order_balancesheet FOREIGN KEY (orderid) REFERENCES order(orderid)
CREATE TABLE IF NOT EXISTS `productimages` (
  `imgid` int(4) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `productid` int(4) DEFAULT NULL,
  `imgurl` varchar(125) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1