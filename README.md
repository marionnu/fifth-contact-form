# お問い合わせフォーム  

## 環境構築  
### Dockerビルド  
1.git clone リンク  
2.docker-compose up -d --build  
＊MySQLは、OSによって起動しない場合があるのでそれぞれのPCに合わせてdocker-compose.ymlファイルを編集してください。  
### Laravel環境構築  
1.docker-compose exec php bash  
2.composer install  
3.env.exampleファイルから.envを作成し、環境変数を変更  
4.php artisan key:generate  
5.php artisan migrate  
6.php artisan db:seed  
## 使用技術  
・PHP 8.0  
・Laravel 8.75  
・MySQL 8.0  

## ER図  
![alt text](img/ER.png)

## URL  
・環境開発  
ログイン画面：http://localhost/login  
問い合わせフォーム：http://localhost/  
・phpMyAdmin ： http://localhost:8080/  

## 本アプリはLaravelを使用し、ユーザー認証機能とお問い合わせ管理機能を備えています。  
以下に動作画面を示します。  
※ユーザー認証画面とお問い合わせ画面を同時に開かないでください。  

### 1. ログイン画面  
![ログイン画面](img/login.png)  
※ご自身で登録後ログインしてください。  
---

### 2. 新規登録画面  
![新規登録画面](img/register.png)  

---

### 3. 管理画面  
![管理画面](img/admin.png)  

---

### 4. お問い合わせフォーム  
![お問い合わせフォーム](img/contact_form.png)  

---

### 5. 確認画面  
![確認画面](img/confirm.png)  
※送信前に内容を確認できます。  

---

### 6. 送信完了画面  
![送信完了画面](img/thanks.png)  
※送信完了メッセージが表示されます。  


## GitHubリポジトリ  
[こちらをクリックしてコードと動作を確認できます](https://github.com/marionnu/fifth-contact-form.git)