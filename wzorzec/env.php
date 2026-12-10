<?php
if (getenv('DB_NAME') === false) {
    putenv('HOST=');
    putenv('DB_NAME=');
    putenv('USERNAME=');
    putenv('PASSWORD=');
}
putenv('CMS_CONTACT_TRANSPORT=mail');