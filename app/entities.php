<?php
declare(strict_types=1);

/**
 * 后台通用 CRUD 的实体描述表。
 * 新增可维护模块时，只需在此追加一项并在 entities.json 对应的菜单中登记。
 */
return [
    'nav' => [
        'table' => 'hn_nav',
        'label' => '导航栏目',
        'order' => 'parent_id ASC, sort_order ASC, id ASC',
        'columns' => ['title', 'url', 'sort_order', 'is_active'],
        'fields' => [
            'title' => ['label' => '栏目名称', 'type' => 'text', 'required' => true, 'max' => 64],
            'parent_id' => ['label' => '上级栏目', 'type' => 'select', 'options' => 'nav_parents', 'default' => 0],
            'url' => ['label' => '链接地址', 'type' => 'url', 'required' => true, 'max' => 255],
            'target' => ['label' => '打开方式', 'type' => 'select', 'options' => 'targets', 'default' => '_self'],
            'sort_order' => ['label' => '排序值', 'type' => 'number', 'default' => 0],
            'is_active' => ['label' => '启用', 'type' => 'checkbox', 'default' => 1],
        ],
    ],
    'banner' => [
        'table' => 'hn_banner',
        'label' => '首页轮播',
        'order' => 'sort_order ASC, id ASC',
        'columns' => ['title', 'image_url', 'link_url', 'sort_order'],
        'fields' => [
            'title' => ['label' => '标题', 'type' => 'text', 'required' => true, 'max' => 128],
            'image_url' => ['label' => '图片 URL', 'type' => 'url', 'required' => true, 'max' => 500],
            'link_url' => ['label' => '跳转链接', 'type' => 'url', 'default' => '#', 'max' => 500],
            'sort_order' => ['label' => '排序值', 'type' => 'number', 'default' => 0],
            'is_active' => ['label' => '启用', 'type' => 'checkbox', 'default' => 1],
        ],
    ],
    'card' => [
        'table' => 'hn_card',
        'label' => '首页三宫格',
        'order' => 'sort_order ASC, id ASC',
        'columns' => ['code', 'title', 'subtitle', 'image_url'],
        'fields' => [
            'code' => ['label' => '标识（instrument/application/parts）', 'type' => 'text', 'required' => true, 'max' => 32],
            'title' => ['label' => '中文标题', 'type' => 'text', 'required' => true, 'max' => 64],
            'subtitle' => ['label' => '英文副标题', 'type' => 'text', 'max' => 64],
            'image_url' => ['label' => '图片 URL', 'type' => 'url', 'required' => true, 'max' => 500],
            'links' => ['label' => '入口链接（每行：名称|地址）', 'type' => 'lines', 'max' => 2000],
            'sort_order' => ['label' => '排序值', 'type' => 'number', 'default' => 0],
            'is_active' => ['label' => '启用', 'type' => 'checkbox', 'default' => 1],
        ],
    ],
    'news' => [
        'table' => 'hn_news',
        'label' => '首页新闻',
        'order' => 'sort_order ASC, id ASC',
        'columns' => ['title', 'publish_date', 'image_url', 'sort_order'],
        'fields' => [
            'title' => ['label' => '新闻标题', 'type' => 'text', 'required' => true, 'max' => 255],
            'url' => ['label' => '新闻链接', 'type' => 'url', 'default' => '#', 'max' => 500],
            'image_url' => ['label' => '封面图 URL', 'type' => 'url', 'max' => 500],
            'publish_date' => ['label' => '发布日期', 'type' => 'date'],
            'sort_order' => ['label' => '排序值', 'type' => 'number', 'default' => 0],
            'is_active' => ['label' => '启用', 'type' => 'checkbox', 'default' => 1],
        ],
    ],
    'footer_column' => [
        'table' => 'hn_footer_column',
        'label' => '页脚栏目组',
        'order' => 'sort_order ASC, id ASC',
        'columns' => ['title', 'sort_order', 'is_active'],
        'fields' => [
            'title' => ['label' => '栏目组名称', 'type' => 'text', 'required' => true, 'max' => 64],
            'sort_order' => ['label' => '排序值', 'type' => 'number', 'default' => 0],
            'is_active' => ['label' => '启用', 'type' => 'checkbox', 'default' => 1],
        ],
    ],
    'footer_link' => [
        'table' => 'hn_footer_link',
        'label' => '页脚链接',
        'order' => 'column_id ASC, sort_order ASC, id ASC',
        'columns' => ['label', 'url', 'column_id', 'sort_order'],
        'fields' => [
            'column_id' => ['label' => '所属栏目组', 'type' => 'select', 'options' => 'footer_columns', 'required' => true],
            'label' => ['label' => '链接文字', 'type' => 'text', 'required' => true, 'max' => 128],
            'url' => ['label' => '链接地址', 'type' => 'url', 'default' => '#', 'max' => 500],
            'image_url' => ['label' => '图片 URL（快速链接用）', 'type' => 'url', 'max' => 500],
            'sort_order' => ['label' => '排序值', 'type' => 'number', 'default' => 0],
            'is_active' => ['label' => '启用', 'type' => 'checkbox', 'default' => 1],
        ],
    ],
    'image' => [
        'table' => 'hn_image',
        'label' => '图片资源',
        'order' => 'category ASC, sort_order ASC, id ASC',
        'columns' => ['title', 'url', 'category', 'sort_order'],
        'fields' => [
            'title' => ['label' => '资源名称', 'type' => 'text', 'required' => true, 'max' => 128],
            'url' => ['label' => '图片 URL', 'type' => 'url', 'required' => true, 'max' => 500],
            'category' => ['label' => '分类', 'type' => 'text', 'default' => '通用', 'max' => 64],
            'note' => ['label' => '备注', 'type' => 'text', 'max' => 255],
            'sort_order' => ['label' => '排序值', 'type' => 'number', 'default' => 0],
        ],
    ],
];
