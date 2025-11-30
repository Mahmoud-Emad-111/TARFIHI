<?php


return [
    'default-permission'                                =>  [
        'title'                                         => 'Default Permissions',
        'sections'                                      =>  [
            [
                'title'                                 => 'Currency',
                'routes'                                => [
                    [
                        'title'                         => 'Currency List',
                        'route'                         => 'admin.currency.index'
                    ],

                    [
                        'title'                         => 'Edit',
                        'route'                         => 'admin.currency.edit'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.currency.update'
                    ]

                ],
            ],

            [
                'title'                                 => 'Payment Gateway',
                'routes'                                => [
                    [
                        'title'                         => 'Create',
                        'route'                         => 'admin.payment.gateway.create'
                    ],
                    [
                        'title'                         => 'Store',
                        'route'                         => 'admin.payment.gateway.store'
                    ],
                    [
                        'title'                         => 'View',
                        'route'                         => 'admin.payment.gateway.view'
                    ],
                    [
                        'title'                         => 'Edit',
                        'route'                         => 'admin.payment.gateway.edit'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.payment.gateway.update'
                    ],
                    [
                        'title'                         => 'Status Update',
                        'route'                         => 'admin.payment.gateway.status.update'
                    ],
                    [
                        'title'                         => 'Remove',
                        'route'                         => 'admin.payment.gateway.remove'
                    ],

                ],
            ],
            [
                'title'                                 => 'Plan',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.plan.index'
                    ],
                    [
                        'title'                         => 'Store',
                        'route'                         => 'admin.plan.update'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.plan.update'
                    ],
                    [
                        'title'                         => 'Status Update',
                        'route'                         => 'admin.plan.update'
                    ],
                    [
                        'title'                         => 'Delete',
                        'route'                         => 'admin.plan.update'
                    ],
                ],
            ],
            [
                'title'                                 => 'Category',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.category.index'
                    ],
                    [
                        'title'                         => 'Store',
                        'route'                         => 'admin.category.update'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.category.update'
                    ],
                    [
                        'title'                         => 'Status Update',
                        'route'                         => 'admin.category.update'
                    ],
                    [
                        'title'                         => 'Delete',
                        'route'                         => 'admin.category.update'
                    ],
                ],
            ],
            [
                'title'                                 => 'Subcategory',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.subcategory.index'
                    ],
                    [
                        'title'                         => 'Store',
                        'route'                         => 'admin.subcategory.update'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.subcategory.update'
                    ],
                    [
                        'title'                         => 'Status Update',
                        'route'                         => 'admin.subcategory.update'
                    ],
                    [
                        'title'                         => 'Delete',
                        'route'                         => 'admin.subcategory.update'
                    ],
                ],
            ],
            [
                'title'                                 => 'Amenity',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.amenity.index'
                    ],
                    [
                        'title'                         => 'Store',
                        'route'                         => 'admin.amenity.update'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.amenity.update'
                    ],
                    [
                        'title'                         => 'Status Update',
                        'route'                         => 'admin.amenity.update'
                    ],
                    [
                        'title'                         => 'Delete',
                        'route'                         => 'admin.amenity.update'
                    ],
                ],
            ],
        ],
    ],
    'services'                                              => [
        'title'                                         => 'Services',
        'sections'                                      =>  [
            [
                'title'                                 => 'property',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.property.index'
                    ],
                    [
                        'title'                         => 'Create',
                        'route'                         => 'admin.property.create'
                    ],
                    [
                        'title'                         => 'Subcategory Fetch',
                        'route'                         => 'admin.property.subcategory.get'
                    ],
                    [
                        'title'                         => 'Store',
                        'route'                         => 'admin.property.store'
                    ],
                    [
                        'title'                         => 'Edit',
                        'route'                         => 'admin.property.edit'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.property.update'
                    ],
                    [
                        'title'                         => 'Delete',
                        'route'                         => 'admin.property.delete'
                    ],
                    [
                        'title'                         => 'Permission Update',
                        'route'                         => 'admin.property.permission.update'
                    ],
                    [
                        'title'                         => 'Pending',
                        'route'                         => 'admin.property.pending'
                    ],
                    [
                        'title'                         => 'Active',
                        'route'                         => 'admin.property.active'
                    ],
                    [
                        'title'                         => 'Canceled',
                        'route'                         => 'admin.property.canceled'
                    ],
                    [
                        'title'                         => 'MyProperty',
                        'route'                         => 'admin.property.myProperty'
                    ],
                    [
                        'title'                         => 'Approved',
                        'route'                         => 'admin.property.approved'
                    ],
                    [
                        'title'                         => 'Rejected',
                        'route'                         => 'admin.property.rejected'
                    ],
                    [
                        'title'                         => 'Social Permission',
                        'route'                         => 'admin.property.social.permission'
                    ],
                ],
            ],
            [
                'title'                                 => 'Transaction',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.transaction-log.index'
                    ],
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.transaction-log.pending'
                    ],
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.transaction-log.active'
                    ],
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.transaction-log.canceled'
                    ],
                ],
            ],
            [
                'title'                                 => 'Property Report',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.property.report.index'
                    ],
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.property.report.delete'
                    ],
                ],
            ],
            [
                'title'                                 => 'Conversation',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.conversation.index'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.conversation.chat'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.conversation.message.send'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.conversation.file.upload'
                    ],
                ],
            ],
            [
                'title'                                 => 'Conversation',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.floor-plan.index'
                    ],
                    [
                        'title'                         => 'Store',
                        'route'                         => 'admin.floor-plan.store'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.floor-plan.update'
                    ],
                    [
                        'title'                         => 'Status Update',
                        'route'                         => 'admin.floor-plan.status.update'
                    ],
                    [
                        'title'                         => 'Delete',
                        'route'                         => 'admin.floor-plan.status.delete'
                    ],
                ],
            ],

        ],
    ],
    'interface-permission'                                         => [
        'title'                                         => 'Interface Panel Permissions',
        'sections'                                      =>  [
            [
                'title'                                 => 'User Care',
                'routes'                                => [
                    [
                        'title'                         => 'User List',
                        'route'                         => 'admin.users.index'
                    ],
                    [
                        'title'                         => 'Active Users',
                        'route'                         => 'admin.users.active'
                    ],
                    [
                        'title'                         => 'Create Users',
                        'route'                         => 'admin.users.create'
                    ],
                    [
                        'title'                         => 'Store Users',
                        'route'                         => 'admin.users.store'
                    ],
                    [
                        'title'                         => 'Banned Users',
                        'route'                         => 'admin.users.banned'
                    ],
                    [
                        'title'                         => 'Email Unverified',
                        'route'                         => 'admin.users.email.unverified'
                    ],
                    [
                        'title'                         => 'Email To Users',
                        'route'                         => 'admin.users.email.users'
                    ],
                    [
                        'title'                         => 'Send Mail To Users',
                        'route'                         => 'admin.users.email.users.send'
                    ],
                    [
                        'title'                         => 'User Details',
                        'route'                         => 'admin.users.details'
                    ],
                    [
                        'title'                         => 'User Details Update',
                        'route'                         => 'admin.users.details.update'
                    ],
                    [
                        'title'                         => 'Login Logs',
                        'route'                         => 'admin.users.login.logs'
                    ],
                    [
                        'title'                         => 'Mail Logs',
                        'route'                         => 'admin.users.mail.logs'
                    ],
                    [
                        'title'                         => 'Send Mail',
                        'route'                         => 'admin.users.send.mail'
                    ],
                    [
                        'title'                         => 'Login as Member',
                        'route'                         => 'admin.users.login.as.member'
                    ],
                    [
                        'title'                         => 'Wallet Balance Update',
                        'route'                         => 'admin.users.wallet.balance.update'
                    ],
                    [
                        'title'                         => 'User Search',
                        'route'                         => 'admin.users.search'
                    ],
                ],
            ],
            [
                'title'                                 => 'Admin Care',
                'routes'                                => [
                    [
                        'title'                         => 'Admin List',
                        'route'                         => 'admin.admins.index'
                    ],
                    [
                        'title'                         => 'Email All Admins',
                        'route'                         => 'admin.admins.email.admins'
                    ],
                    [
                        'title'                         => 'Delete Admin',
                        'route'                         => 'admin.admins.admin.delete'
                    ],
                    [
                        'title'                         => 'Send Email',
                        'route'                         => 'admin.admins.send.email'
                    ],
                    [
                        'title'                         => 'Search',
                        'route'                         => 'admin.admins.search'
                    ],
                    [
                        'title'                         => 'Store',
                        'route'                         => 'admin.admins.admin.store'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.admins.admin.update'
                    ],
                    [
                        'title'                         => 'Status Update',
                        'route'                         => 'admin.admins.admin.status.update'
                    ],
                ],
            ],
            [
                'title'                                 => 'Role & Permissions',
                'routes'                                => [
                    [
                        'title'                         => 'Role List',
                        'route'                         => 'admin.admins.role.index'
                    ],
                    [
                        'title'                         => 'Role Store',
                        'route'                         => 'admin.admins.role.store'
                    ],
                    [
                        'title'                         => 'Role Update',
                        'route'                         => 'admin.admins.role.update'
                    ],
                    [
                        'title'                         => 'Role Delete',
                        'route'                         => 'admin.admins.role.delete'
                    ],
                    [
                        'title'                         => 'Permission List',
                        'route'                         => 'admin.admins.role.permission.index'
                    ],
                    [
                        'title'                         => 'Permission Create',
                        'route'                         => 'admin.admins.role.permission.create'
                    ],
                    [
                        'title'                         => 'Permission Store',
                        'route'                         => 'admin.admins.role.permission.store'
                    ],
                    [
                        'title'                         => 'Permission Edit',
                        'route'                         => 'admin.admins.role.permission.edit'
                    ],
                    [
                        'title'                         => 'Permission Update',
                        'route'                         => 'admin.admins.role.permission.update'
                    ],
                    [
                        'title'                         => 'Permission Delete',
                        'route'                         => 'admin.admins.role.permission.delete'
                    ],
                    [
                        'title'                         => 'Permission View',
                        'route'                         => 'admin.admins.role.permission'
                    ],
                ],
            ],
        ],
    ],
    'settings-permission'                                          => [
        'title'                                         => 'Settings Permissions',
        'sections'                                      =>  [
            [
                'title'                                 => 'Web Settings',
                'routes'                                => [
                    [
                        'title'                         => 'Basic Settings',
                        'route'                         => 'admin.web.settings.basic.settings'
                    ],
                    [
                        'title'                         => 'Basic Settings Update',
                        'route'                         => 'admin.web.settings.basic.settings.update'
                    ],
                    [
                        'title'                         => 'Basic Settings Activation Update',
                        'route'                         => 'admin.web.settings.basic.settings.activation.update'
                    ],
                    [
                        'title'                         => 'Image Assets',
                        'route'                         => 'admin.web.settings.image.assets'
                    ],
                    [
                        'title'                         => 'Image Assets Update',
                        'route'                         => 'admin.web.settings.image.assets.update'
                    ],
                    [
                        'title'                         => 'Setup Seo',
                        'route'                         => 'admin.web.settings.setup.seo'
                    ],
                    [
                        'title'                         => 'Seo Update',
                        'route'                         => 'admin.web.settings.setup.seo.update'
                    ],

                ],
            ],
            [
                'title'                                 => 'App Settings',
                'routes'                                => [
                    [
                        'title'                         => 'Splash Screen',
                        'route'                         => 'admin.app.settings.splash.screen'
                    ],
                    [
                        'title'                         => 'Splash Screen Update',
                        'route'                         => 'admin.app.settings.splash.screen.update'
                    ],
                    [
                        'title'                         => 'Onboard Screens',
                        'route'                         => 'admin.app.settings.onboard.screens'
                    ],
                    [
                        'title'                         => 'Onboard Screen Store',
                        'route'                         => 'admin.app.settings.onboard.screen.store'
                    ],
                    [
                        'title'                         => 'Onboard Screen Update',
                        'route'                         => 'admin.app.settings.onboard.screen.update'
                    ],
                    [
                        'title'                         => 'Onboard Screen Status Update',
                        'route'                         => 'admin.app.settings.onboard.screen.status.update'
                    ],
                    [
                        'title'                         => 'Onboard Screen Delete',
                        'route'                         => 'admin.app.settings.onboard.screen.delete'
                    ]
                ],
            ],
            [
                'title'                                 => 'Setup Email',
                'routes'                                => [
                    [
                        'title'                         => 'Email Configuration',
                        'route'                         => 'admin.setup.email.config'
                    ],
                    [
                        'title'                         => 'Email Configuration Update',
                        'route'                         => 'admin.setup.email.config.update'
                    ],
                    [
                        'title'                         => 'Test Mail Send',
                        'route'                         => 'admin.setup.email.test.mail.send'
                    ],
                ],
            ],

            [
                'title'                                 => 'Setup Sections',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.setup.sections.section'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.setup.sections.update'
                    ],
                    [
                        'title'                         => 'Item Store',
                        'route'                         => 'admin.setup.sections.item.store'
                    ],
                    [
                        'title'                         => 'Item Update',
                        'route'                         => 'admin.setup.sections.item.update'
                    ],
                    [
                        'title'                         => 'Item Delete',
                        'route'                         => 'admin.setup.sections.item.delete'
                    ],
                    [
                        'title'                         => 'Announcement Category Index',
                        'route'                         => 'admin.setup.sections.announcement.category.index'
                    ],
                    [
                        'title'                         => 'Announcement Category Create',
                        'route'                         => 'admin.setup.sections.announcement.category.create'
                    ],
                    [
                        'title'                         => 'Announcement Category Update',
                        'route'                         => 'admin.setup.sections.announcement.category.update'
                    ],
                    [
                        'title'                         => 'Announcement Category Delete',
                        'route'                         => 'admin.setup.sections.announcement.category.delete'
                    ],
                    [
                        'title'                         => 'Announcement Category Status Update',
                        'route'                         => 'admin.setup.sections.announcement.category.status.update'
                    ],
                    [
                        'title'                         => 'Announcement Index',
                        'route'                         => 'admin.setup.sections.announcement.index'
                    ],
                    [
                        'title'                         => 'Announcement Create',
                        'route'                         => 'admin.setup.sections.announcement.create'
                    ],
                    [
                        'title'                         => 'Announcement Store',
                        'route'                         => 'admin.setup.sections.announcement.store'
                    ],
                    [
                        'title'                         => 'Announcement Edit',
                        'route'                         => 'admin.setup.sections.announcement.edit'
                    ],
                    [
                        'title'                         => 'Announcement Update',
                        'route'                         => 'admin.setup.sections.announcement.update'
                    ],
                    [
                        'title'                         => 'Announcement Status Update',
                        'route'                         => 'admin.setup.sections.announcement.status.update'
                    ],
                    [
                        'title'                         => 'Announcement Delete',
                        'route'                         => 'admin.setup.sections.announcement.delete'
                    ],
                ],
            ],
            [
                'title'                                 => 'Setup Pages',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.setup.pages.index'
                    ],
                    [
                        'title'                         => 'Details',
                        'route'                         => 'admin.setup.pages.details'
                    ],
                    [
                        'title'                         => 'Update Sections',
                        'route'                         => 'admin.setup.pages.update.section'
                    ],
                    [
                        'title'                         => 'Status Update',
                        'route'                         => 'admin.setup.pages.status.update'
                    ],
                ],
            ],
            [
                'title'                                 => 'Language',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.languages.index'
                    ],
                    [
                        'title'                         => 'Store',
                        'route'                         => 'admin.languages.store'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.languages.update'
                    ],
                    [
                        'title'                         => 'Status Update',
                        'route'                         => 'admin.languages.status.update'
                    ],
                    [
                        'title'                         => 'Info',
                        'route'                         => 'admin.languages.info'
                    ],
                    [
                        'title'                         => 'Import',
                        'route'                         => 'admin.languages.import'
                    ],
                    [
                        'title'                         => 'Delete',
                        'route'                         => 'admin.languages.delete'
                    ],
                    [
                        'title'                         => 'Switch',
                        'route'                         => 'admin.languages.switch'
                    ],
                    [
                        'title'                         => 'Download',
                        'route'                         => 'admin.languages.download'
                    ],
                ],
            ],
            [
                'title'                                 => 'Extensions',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.extensions.index'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.extensions.update'
                    ],
                    [
                        'title'                         => 'Status Update',
                        'route'                         => 'admin.extensions.status.update'
                    ],
                ],
            ],
            [
                'title'                                 => 'Push Notification',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.push.notification.index'
                    ],
                    [
                        'title'                         => 'Config',
                        'route'                         => 'admin.push.notification.config'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.push.notification.update'
                    ],
                    [
                        'title'                         => 'Send',
                        'route'                         => 'admin.push.notification.send'
                    ],
                    [
                        'title'                         => 'Broadcast Update',
                        'route'                         => 'admin.push.notification.broadcast.config.update'
                    ],
                ],
            ],
            [
                'title'                                 => 'Useful Links',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.useful.links.index'
                    ],
                    [
                        'title'                         => 'Store',
                        'route'                         => 'admin.useful.links.store'
                    ],
                    [
                        'title'                         => 'Status Update',
                        'route'                         => 'admin.useful.links.status.update'
                    ],
                    [
                        'title'                         => 'Edit',
                        'route'                         => 'admin.useful.links.edit'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.useful.links.update'
                    ],
                    [
                        'title'                         => 'Delete',
                        'route'                         => 'admin.useful.links.delete'
                    ],
                ],
            ],
            [
                'title'                                 => 'Social Share Permission',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.social.share.index'
                    ],
                    [
                        'title'                         => 'Store',
                        'route'                         => 'admin.social.share.permission'
                    ],

                ],
            ],
        ],
    ],
    'transaction-log-permission'                                           => [
        'title'                                         => 'Transaction Logs Permissions',
        'sections'                                      =>  [
            [
                'title'                                 => 'Payment Link Logs',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.payment.link.index'
                    ],
                    [
                        'title'                         => 'All Link',
                        'route'                         => 'admin.payment.link.all.link'
                    ],
                    [
                        'title'                         => 'Active',
                        'route'                         => 'admin.payment.link.active.link'
                    ],
                    [
                        'title'                         => 'Closed',
                        'route'                         => 'admin.payment.link.closed.link'
                    ],
                    [
                        'title'                         => 'Transfer Details',
                        'route'                         => 'admin.payment.link.Details'
                    ],

                ],
            ],
            [
                'title'                                 => 'Product Link Logs',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.product.link.index'
                    ],
                    [
                        'title'                         => 'All Link',
                        'route'                         => 'admin.product.link.all.link'
                    ],
                    [
                        'title'                         => 'Active',
                        'route'                         => 'admin.product.link.active.link'
                    ],
                    [
                        'title'                         => 'Inactive',
                        'route'                         => 'admin.product.link.closed.link'
                    ],
                    [
                        'title'                         => 'Transfer Details',
                        'route'                         => 'admin.product.link.Details'
                    ],

                ],
            ],
            [
                'title'                                 => 'Invoice Logs',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.invoice.index'
                    ],
                    [
                        'title'                         => 'All Invoice',
                        'route'                         => 'admin.invoice.all.invoice'
                    ],
                    [
                        'title'                         => 'Paid Invoice',
                        'route'                         => 'admin.invoice.paid.invoice'
                    ],
                    [
                        'title'                         => 'Unpaid Invoice',
                        'route'                         => 'admin.invoice.unpaid.invoice'
                    ],
                    [
                        'title'                         => 'Draft Invoice',
                        'route'                         => 'admin.draft.invoice'
                    ],
                    [
                        'title'                         => 'download',
                        'route'                         => 'admin.invoice.download'
                    ],
                    [
                        'title'                         => 'Details',
                        'route'                         => 'admin.invoice.details'
                    ],

                ],
            ],
            [
                'title'                                 => 'Money Out Logs',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.money.out.index'
                    ],
                    [
                        'title'                         => 'Pending',
                        'route'                         => 'admin.money.out.pending'
                    ],
                    [
                        'title'                         => 'Complete',
                        'route'                         => 'admin.money.out.complete'
                    ],
                    [
                        'title'                         => 'Canceled',
                        'route'                         => 'admin.money.out.canceled'
                    ],
                    [
                        'title'                         => 'Details',
                        'route'                         => 'admin.money.out.details'
                    ],
                    [
                        'title'                         => 'Approve',
                        'route'                         => 'admin.money.out.approved'
                    ],
                    [
                        'title'                         => 'Reject',
                        'route'                         => 'admin.money.out.rejected'
                    ],

                ],
            ],

        ],
    ],
    'support-permission'                                           => [
        'title'                                         => 'Support Permissions',
        'sections'                                      =>  [
            [
                'title'                                 => 'Support Ticket',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.support.ticket.index'
                    ],
                    [
                        'title'                         => 'Active',
                        'route'                         => 'admin.support.ticket.active'
                    ],
                    [
                        'title'                         => 'Pending',
                        'route'                         => 'admin.support.ticket.pending'
                    ],
                    [
                        'title'                         => 'Solved',
                        'route'                         => 'admin.support.ticket.solved'
                    ],
                    [
                        'title'                         => 'Conversation',
                        'route'                         => 'admin.support.ticket.conversation'
                    ],
                    [
                        'title'                         => 'Reply Message',
                        'route'                         => 'admin.support.ticket.messaage.reply'
                    ],
                    [
                        'title'                         => 'Solve',
                        'route'                         => 'admin.support.ticket.solve'
                    ],
                    [
                        'title'                         => 'Create',
                        'route'                         => 'admin.support.ticket.create'
                    ],
                    [
                        'title'                         => 'Store',
                        'route'                         => 'admin.support.ticket.store'
                    ],
                    [
                        'title'                         => 'Bulk Delete',
                        'route'                         => 'admin.support.ticket.bulk.delete'
                    ],
                    [
                        'title'                         => 'Delete',
                        'route'                         => 'admin.support.ticket.delete'
                    ],
                ],
            ],
            [
                'title'                                 => 'Contact Message',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.contact.messages.index'
                    ],
                    [
                        'title'                         => 'Reply',
                        'route'                         => 'admin.contact.messages.reply'
                    ],

                ],
            ],
            [
                'title'                                 => 'Subscriber',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.subscriber.index'
                    ],
                    [
                        'title'                         => 'Send Mail',
                        'route'                         => 'admin.subscriber.send.mail'
                    ],

                ],
            ],
        ],
    ],
    'bonus-permission'                                  => [
        'title'                                         => 'Bonus Permissions',
        'sections'                                      =>  [
            [
                'title'                                 => 'Server Info',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.server.info.index'
                    ],
                ],
            ],
            [
                'title'                                 => 'Error Logs',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.error.logs.index'
                    ]
                ],
            ],
            [
                'title'                                 => 'Cache',
                'routes'                                => [
                    [
                        'title'                         => 'Cache',
                        'route'                         => 'admin.cache.index'
                    ],
                ],
            ],
            [
                'title'                                 => 'GDPR Cookie',
                'routes'                                => [
                    [
                        'title'                         => 'Index',
                        'route'                         => 'admin.cookie.index'
                    ],
                    [
                        'title'                         => 'Update',
                        'route'                         => 'admin.cookie.update'
                    ],
                ],
            ],

        ],
    ],
];
