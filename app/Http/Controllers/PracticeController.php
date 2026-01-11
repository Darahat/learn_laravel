<?php
class User{
 const string STATUS_ACTIVE = 'active';
 const int MAX_LOGIN_ATTEMPTS = 5;
 const array ALLOWED_ROLES = ['admin', 'user'];
 private string|int $id;
 private Countable&ArrayAccess $collection;
 private true $alwaysTrue = true;


}

interFace Logger {
    const string DEFAULT_CHANNEL = 'app';
}
