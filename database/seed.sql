-- 海能技术官网初始数据（图片全部沿用原站远程 URL）
SET NAMES utf8mb4;
USE `hanon_site`;

-- ---------- 基础配置 ----------
INSERT INTO `hn_setting` (`setting_key`, `setting_value`, `group_name`, `sort_order`) VALUES
('site_name', '海能技术', 'basic', 10),
('site_slogan', '科学仪器服务商', 'basic', 20),
('seo_title', '海能技术 - 科学仪器服务商', 'seo', 10),
('seo_keywords', '海能-科学仪器服务商', 'seo', 20),
('seo_description', '海能技术致力为食品、药品、医疗、农业、环保、地质、化工等领域提供仪器与方法的解决方案。', 'seo', 30),
('brand_cn', '海能技术', 'topbar', 10),
('brand_number', '920476', 'topbar', 20),
('email_url', 'http://mail.hanon.cc/', 'topbar', 30),
('language_text', 'Language', 'topbar', 40),
('phone', '400-618-6188', 'footer', 10),
('address', '山东省济南市高新区经十路7000号<br />汉峪金谷A3地块1号楼第四层', 'footer', 20),
('icp', '沪ICP备2025136820号-4', 'footer', 30),
('copyright', '版权所有(C) 海能基石技术有限公司', 'footer', 40),
('logo_url', 'https://www.hanon.cc/images/logo.jpg', 'image', 10),
('email_icon', 'https://www.hanon.cc/images/e-mail.png', 'image', 20),
('phone_icon', 'https://www.hanon.cc/images/top_phone.png', 'image', 30),
('wechat_icon', 'https://www.hanon.cc/images/top_weixin.png', 'image', 40),
('qr_phone', 'https://www.hanon.cc/images/erweima.png', 'image', 50),
('qr_wechat', 'https://www.hanon.cc/images/erweima2.jpg', 'image', 60),
('more_icon', 'https://www.hanon.cc/images/home_more.png', 'image', 70),
('search_action', 'https://www.hanon.cc/product_key.php', 'function', 10),
('lang_cn_url', '/', 'language', 10),
('lang_cn_flag', 'https://www.hanon.cc/uploads/image/20160628/1467090728.png', 'language', 20),
('lang_en_url', 'https://www.hanonlab.com/', 'language', 30),
('lang_en_flag', 'https://www.hanon.cc/uploads/image/20160628/1467094003.png', 'language', 40),
('lang_ru_url', 'http://www.hanon-rus.ru/', 'language', 50),
('lang_ru_flag', 'https://www.hanon.cc/uploads/image/20160628/1467091863.png', 'language', 60)
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

-- ---------- 导航栏目 ----------
INSERT INTO `hn_nav` (`id`, `parent_id`, `title`, `url`, `target`, `sort_order`, `is_active`) VALUES
(1, 0, '首页', '/', '_self', 10, 1),
(2, 0, '产品中心', '/yiqi/yiqitj', '_self', 20, 1),
(3, 0, '应用方案', '#', '_self', 30, 1),
(4, 0, '行业应用', '#', '_self', 40, 1),
(5, 0, '技术支持', '#', '_self', 50, 1),
(6, 0, '分布网络', '/wangluo', '_self', 60, 1),
(7, 0, '视频中心', '/videocenter/xmtyy', '_self', 70, 1),
(8, 0, '联系我们', '/contact', '_self', 80, 1),
(11, 2, '高效液相色谱系列', '/yiqi/gpspxl', '_self', 10, 1),
(12, 2, '有机元素分析系列', '/yiqi/ysfxcpxl', '_self', 20, 1),
(13, 2, '样品前处理系列', '/yiqi/qclxl', '_self', 30, 1),
(14, 2, '物理光学系列', '/yiqi/wlgxcpxl', '_self', 40, 1),
(15, 2, '电化学系列', '/yiqi/dgxxl', '_self', 50, 1),
(16, 2, '气相离子迁移谱', '/yiqi/lzqyp', '_self', 60, 1),
(17, 2, '洗瓶机系列', '/yiqi/syscysb', '_self', 70, 1),
(18, 2, '近红外光谱系列', '/yiqi/iwgpxl', '_self', 80, 1),
(19, 2, '药品检验系列', '/yiqi/ypjyxl', '_self', 90, 1),
(20, 2, '通用仪器系列', '/yiqi/cyyq', '_self', 100, 1),
(21, 2, '阳离子交换量测定仪', '/yiqi/ylzjilcdy', '_self', 110, 1),
(31, 3, '凯氏定氮仪', '/fangan/ddy0', '_self', 10, 1),
(32, 3, '微波消解仪', '/fangan/wbxjy0', '_self', 20, 1),
(33, 3, '杜马斯定氮仪', '/fangan/dmsddy0', '_self', 30, 1),
(34, 3, '液相色谱系统', '/fangan/yxspy', '_self', 40, 1),
(35, 3, '气相离子迁移谱', '/fangan/lzqyp11', '_self', 50, 1),
(36, 3, '自动滴定仪', '/fangan/ddy0123456', '_self', 60, 1),
(37, 3, '折光仪', '/fangan/zgy012', '_self', 70, 1),
(38, 3, '旋光仪', '/fangan/xgy012', '_self', 80, 1),
(39, 3, '熔点仪', '/fangan/rdy01', '_self', 90, 1),
(40, 3, '纤维测定仪', '/fangan/xwcdy01', '_self', 100, 1),
(41, 3, '索氏提取仪', '/fangan/zfcdy012', '_self', 110, 1),
(42, 3, '全自动固相萃取仪', '/fangan/gxqy0', '_self', 120, 1),
(43, 3, '消解仪', '/fangan/xjy01', '_self', 130, 1),
(44, 3, '二氧化硫测定仪', '/fangan/eyilcllcdy01', '_self', 140, 1),
(45, 3, '紫外分光光度计', '/fangan/zwfggdj', '_self', 150, 1),
(46, 3, '食用油品质检测仪', '/fangan/syypzjcy', '_self', 160, 1),
(47, 3, '近红外光谱仪', '/fangan/jiwgpy0', '_self', 170, 1),
(48, 3, '阳离子交换量测定仪', '/fangan/ylzjilcdy01', '_self', 180, 1),
(49, 3, '快速溶剂萃取仪', '/fangan/rjqy', '_self', 190, 1),
(50, 3, '元素分析仪', '/fangan/ysfxy0', '_self', 200, 1),
(61, 4, '食品', '/hangye/sp', '_self', 10, 1),
(62, 4, '制药', '/hangye/yl', '_self', 20, 1),
(63, 4, '农业', '/hangye/ny', '_self', 30, 1),
(64, 4, '化工', '/hangye/ig', '_self', 40, 1),
(65, 4, '环境分析', '/hangye/ib', '_self', 50, 1),
(66, 4, '饲料', '/hangye/sl', '_self', 60, 1),
(67, 4, '其他', '/hangye/fxix', '_self', 70, 1),
(71, 5, '产品FAQ', '/jishu/cpfaq', '_self', 10, 1),
(72, 5, '在线视频', '/jishu/zxsp', '_self', 20, 1),
(73, 5, '国家标准', '/jishu/gjbz', '_self', 30, 1),
(81, 7, '新媒体运营', '/videocenter/xmtyy', '_self', 10, 1),
(82, 7, '技术支持', '/jishu/zxsp', '_self', 20, 1)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `url` = VALUES(`url`), `sort_order` = VALUES(`sort_order`);

-- ---------- 首页轮播 ----------
INSERT INTO `hn_banner` (`id`, `title`, `image_url`, `link_url`, `sort_order`, `is_active`) VALUES
(1, '海能20周年', 'https://www.hanon.cc/uploads/image/20261123/1795429492.jpg', 'https://www.hanon.cc/company-20th-anniversary/Hanon-Group.html', 10, 1),
(2, '品牌宣传', 'https://www.hanon.cc/uploads/image/20250815/1755240842.jpg', '#', 20, 1),
(3, '新品推荐', 'https://www.hanon.cc/uploads/image/20260109/1767949810.jpg', 'https://www.hanon.cc/yiqi/show-329.html', 30, 1),
(4, '产品推荐', 'https://www.hanon.cc/uploads/image/20250514/1747187701.jpg', 'https://www.hanon.cc/yiqi/show-328.html', 40, 1),
(5, '定制部件', 'https://www.hanon.cc/uploads/image/20230423/1682217739.jpg', 'https://www.hanon.cc/peijian', 50, 1)
ON DUPLICATE KEY UPDATE `image_url` = VALUES(`image_url`), `link_url` = VALUES(`link_url`);

-- ---------- 首页三宫格 ----------
INSERT INTO `hn_card` (`id`, `code`, `title`, `subtitle`, `image_url`, `links`, `sort_order`, `is_active`) VALUES
(1, 'instrument', '仪器', 'Instrument', 'https://www.hanon.cc/images/home_product01.jpg', '[{"label":"产品中心","url":"/yiqi/yiqitj"}]', 10, 1),
(2, 'application', '应用', 'Application', 'https://www.hanon.cc/images/home_product02.jpg', '[{"label":"应用行业","url":"/hangye/fan_sp"},{"label":"解决方案","url":"/fangan/yyjjfa"}]', 20, 1),
(3, 'parts', '定制部件', 'Parts Service', 'https://www.hanon.cc/images/home_product03.jpg', '[{"label":"钣金","url":"/peijian"},{"label":"模塑","url":"/peijian"},{"label":"流体","url":"/peijian"},{"label":"机加工","url":"/peijian"}]', 30, 1)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `image_url` = VALUES(`image_url`), `links` = VALUES(`links`);

-- ---------- 首页新闻 ----------
INSERT INTO `hn_news` (`id`, `title`, `url`, `image_url`, `publish_date`, `sort_order`, `is_active`) VALUES
(1, '【海能20周年】长久！稳定！才是可靠！', '/news/in20zncjwdcskk.html', 'https://www.hanon.cc/uploads/image/20261129/1795919832.jpg', '2026-11-29', 10, 1),
(2, '慕尼黑上海分析生化展进行时，海能技术E6.6512技术交流持续在线', '/news/mnisifxsizjxsinjse66512jsjlcxzx.html', 'https://www.hanon.cc/uploads/image/20261117/1794933535.jpg', '2026-11-17', 20, 1),
(3, '贴近用户，从每一次见面延续，海能再赴ARABLAB', '/news/tjyicmycjmyxinzfarablab.html', 'https://www.hanon.cc/uploads/image/20261030/1793366313.jpg', '2026-10-30', 30, 1)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `url` = VALUES(`url`), `image_url` = VALUES(`image_url`);

-- ---------- 页脚栏目组 ----------
INSERT INTO `hn_footer_column` (`id`, `title`, `sort_order`, `is_active`) VALUES
(1, '关于我们', 10, 1),
(2, '海能控股', 20, 1),
(3, '新闻动态', 30, 1),
(4, '投资者关系', 40, 1),
(5, '招贤纳士', 50, 1),
(6, '快速链接', 60, 1)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- ---------- 页脚链接 ----------
INSERT INTO `hn_footer_link` (`id`, `column_id`, `label`, `url`, `image_url`, `sort_order`, `is_active`) VALUES
(1, 1, '公司简介', '/about/gsjj', '', 10, 1),
(2, 1, '海能文化', '/about/inwi', '', 20, 1),
(3, 1, '发展历程', '/about/fzlc', '', 30, 1),
(4, 1, '企业资质', '/about/qyzz', '', 40, 1),
(5, 1, '中外客户', 'http://www.hanon.cc/user/', '', 50, 1),
(11, 2, '山东海能', '/konggu/sdin.html', '', 10, 1),
(12, 2, '悟空仪器', '/konggu/wkyq.html', '', 20, 1),
(13, 2, '德国G.A.S.', '/konggu/dg_gas0.html', '', 30, 1),
(14, 2, '上海新仪', '/konggu/siin0.html', '', 40, 1),
(15, 2, '新仪科学', '/konggu/szxy.html', '', 50, 1),
(16, 2, '海森仪器', '/konggu/isyq.html', '', 60, 1),
(17, 2, '白小白', '/konggu/gsyl.html', '', 70, 1),
(18, 2, '武汉海能', '/konggu/cdin0.html', '', 80, 1),
(19, 2, '南京海能', '/konggu/njin.html', '', 90, 1),
(20, 2, '郑州海能', '/konggu/zzin.html', '', 100, 1),
(31, 3, '公司新闻', '/news/gsxw', '', 10, 1),
(41, 4, '证券概况', '/touzi/zqgk', '', 10, 1),
(42, 4, '投资者服务', '/touzi/tzzfw', '', 20, 1),
(43, 4, '公司公告', '/touzi/gsgg', '', 30, 1),
(44, 4, '分红派息', '/touzi/fipx', '', 40, 1),
(45, 4, '投资者信箱', '/touzi/tzzxx', '', 50, 1),
(46, 4, '股市行情', '/touzi/gsxq', '', 60, 1),
(47, 4, '股东情况', '/touzi/gdqk', '', 70, 1),
(48, 4, '投资者教育', '/touzi/tzzjy', '', 80, 1),
(51, 5, '社会招聘', '/jobs/zpdt', '', 10, 1),
(52, 5, '校园招聘', '/jobs/yzp', '', 20, 1),
(61, 6, '新仪科学', 'http://www.sineo.cn', 'https://www.hanon.cc/uploads/image/20160720/1468984687.png', 10, 1),
(62, 6, '德国G.A.S', 'https://www.gas-dortmund.de/?lan=2', 'https://www.hanon.cc/uploads/image/20170209/1486627060.png', 20, 1),
(63, 6, '悟空仪器', 'http://www.wooking.com/', 'https://www.hanon.cc/uploads/image/20200630/1593491027.png', 30, 1),
(64, 6, '海森仪器', 'http://www.haosoo.com.cn/', 'https://www.hanon.cc/uploads/image/20230224/1677207357.png', 40, 1),
(65, 6, '白小白科技', 'https://www.bayesmart.com/', 'https://www.hanon.cc/uploads/image/20240509/1715236122.png', 50, 1),
(66, 6, '安杰科技', 'http://www.anjie.net.cn/', 'https://www.hanon.cc/uploads/image/20210218/1613638144.png', 60, 1),
(67, 6, '民用仪器购买链接', 'https://shop111654634.taobao.com/', 'https://www.hanon.cc/uploads/image/20170515/1494839298.png', 70, 1)
ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `url` = VALUES(`url`), `image_url` = VALUES(`image_url`);

-- ---------- 图片资源库 ----------
INSERT INTO `hn_image` (`id`, `title`, `url`, `category`, `note`, `sort_order`) VALUES
(1, 'Logo', 'https://www.hanon.cc/images/logo.jpg', '品牌', '站点主 Logo', 10),
(2, '邮箱图标', 'https://www.hanon.cc/images/e-mail.png', '图标', '顶部工具栏', 20),
(3, '电话图标', 'https://www.hanon.cc/images/top_phone.png', '图标', '顶部工具栏', 30),
(4, '微信图标', 'https://www.hanon.cc/images/top_weixin.png', '图标', '顶部工具栏', 40),
(5, '官网移动端二维码', 'https://www.hanon.cc/images/erweima.png', '二维码', '顶部与页脚', 50),
(6, '官方微信二维码', 'https://www.hanon.cc/images/erweima2.jpg', '二维码', '顶部与页脚', 60),
(7, '了解更多箭头', 'https://www.hanon.cc/images/home_more.png', '图标', '三宫格', 70),
(8, '仪器入口图', 'https://www.hanon.cc/images/home_product01.jpg', '首页模块', '三宫格', 80),
(9, '应用入口图', 'https://www.hanon.cc/images/home_product02.jpg', '首页模块', '三宫格', 90),
(10, '定制部件入口图', 'https://www.hanon.cc/images/home_product03.jpg', '首页模块', '三宫格', 100),
(11, 'Banner 20周年', 'https://www.hanon.cc/uploads/image/20261123/1795429492.jpg', '轮播', '轮播图1', 110),
(12, 'Banner 品牌', 'https://www.hanon.cc/uploads/image/20250815/1755240842.jpg', '轮播', '轮播图2', 120),
(13, 'Banner 新品', 'https://www.hanon.cc/uploads/image/20260109/1767949810.jpg', '轮播', '轮播图3', 130),
(14, 'Banner 产品', 'https://www.hanon.cc/uploads/image/20250514/1747187701.jpg', '轮播', '轮播图4', 140),
(15, 'Banner 部件', 'https://www.hanon.cc/uploads/image/20230423/1682217739.jpg', '轮播', '轮播图5', 150),
(16, '新闻图1', 'https://www.hanon.cc/uploads/image/20261129/1795919832.jpg', '新闻', '20周年', 160),
(17, '新闻图2', 'https://www.hanon.cc/uploads/image/20261117/1794933535.jpg', '新闻', '慕尼黑展', 170),
(18, '新闻图3', 'https://www.hanon.cc/uploads/image/20261030/1793366313.jpg', '新闻', 'ARABLAB', 180),
(19, '简体中文旗', 'https://www.hanon.cc/uploads/image/20160628/1467090728.png', '语言', '', 190),
(20, 'English旗', 'https://www.hanon.cc/uploads/image/20160628/1467094003.png', '语言', '', 200),
(21, 'Pусский旗', 'https://www.hanon.cc/uploads/image/20160628/1467091863.png', '语言', '', 210),
(22, 'about_banner', 'https://www.hanon.cc/images/about_banner.jpg', '栏目背景', '关于我们', 220),
(23, 'product_banner', 'https://www.hanon.cc/images/product_banner.jpg', '栏目背景', '产品中心', 230),
(24, 'solution_banner', 'https://www.hanon.cc/images/solution_banner.jpg', '栏目背景', '应用方案', 240),
(25, 'network_banner', 'https://www.hanon.cc/images/network_banner.jpg', '栏目背景', '分布网络', 250),
(26, 'news_banner', 'https://www.hanon.cc/images/news_banner.jpg', '栏目背景', '新闻', 260),
(27, 'investor_banner', 'https://www.hanon.cc/images/investor_banner.jpg', '栏目背景', '投资者关系', 270),
(28, 'support_banner', 'https://www.hanon.cc/images/support_banner.jpg', '栏目背景', '技术支持', 280),
(29, 'careers_banner', 'https://www.hanon.cc/images/careers_banner.jpg', '栏目背景', '招贤纳士', 290)
ON DUPLICATE KEY UPDATE `url` = VALUES(`url`), `category` = VALUES(`category`);
