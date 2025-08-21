<?php
class AdminLoginCest
{
    public function AdminLogin(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/admin');
        $I->see('Admin Login');
        $I->fillField("email","admin@gmail.com");
        $I->fillField("password","123456");
        $I->click('login-button');
        $I->expect('Expect user login');
        $I->see('MENUS');
    }
    public function LoginwithInvalidCredentials(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/admin');
        $I->see('Admin Login');
      //  $I->fillField("email","admin@gmail.com");
        $I->fillField("password","12345");
        $I->click('login-button');
        $I->expect("invalid Credentials");
        $I->see('Invalid email or password');

    }
    

}
