# 學校管理系統 API
一套管理學校使用者的系統，可以根據不同使用者使用相對應的功能。

## 使用說明

### 安裝依賴
```shell
composer install
```

### 設定JWT參數 (.env)
```env
JWT_SECRET
JWT_TTL
```

### 設定CORS (.env)
```env
WEB_URL
```

## 功能

### JWT 登入
使用者登入成功時會生成JWT token放入到Cookie中傳給前端。
當某些路由設定中間件時可以透過JWT token來判斷當前使用者是否有權限。

### 使用者
可以修改本身的資訊。

### 管理員 admin
可以修改老師和學生的使用者資訊。

## 老師 teacher
可以修改學生的使用者資訊。

## 學生 student
查看該學生的資訊。