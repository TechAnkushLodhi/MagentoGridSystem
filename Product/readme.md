Echo/Product
├── registration.php
├── composer.json
├── etc
│   ├── module.xml
│   ├── acl.xml
|   |   di.xml
        db_schema.xml
│   ├── adminhtml
│   │   ├── menu.xml
│   │   └── routes.xml

├── Controller
│   └── Adminhtml
│       └── Product
│           ├── Index.php
│           ├── NewAction.php
│           ├── Edit.php
│           ├── Save.php
│           └── Delete.php
├── Model
│   ├── Product.php
│   ├── ResourceModel
│   │   ├── Product.php
│   │   └── Product
│   │       └── Collection.php
│   └── ProductDataProvider.php
├── view
│   └── adminhtml
│       ├── layout
│       │   └── echo_product_index.xml
│       └── ui_component
│           ├── echo_product_listing.xml
│           └── echo_product_form.xml
└── etc
    └── (already above)
