<?php

class AdminListCest
{
    public function beforeLogin(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/admin');
        $I->see('Admin Login');
        $I->fillField("email","admin@gmail.com");
        $I->fillField("password","123456");
        $I->click('login-button');
        $I->expect('Expect user login');
        $I->see('MENUS');
    }

    // tests
    public function AdminList(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/admin/admin-list');
        $I->click('//*[@id="right-panel"]/div[1]/div[2]/div/div/div/div[1]/div/a');  //Add Admin
        $I->see('Add Admin');
        // $I->see('Not Found');
        // $I->click('Edit' ,\Codeception\Util\Locator::elementAt('//table/tr', -1));
        // $I->see('Add Admin');
        $I->amGoingTo('Fill new admin create form');
        $I->fillField('name',"david");
        $I->fillField('email',"david@gmail.com");
        $I->fillField('password',"12345678");
        $I->attachFile('profile',"img.jpg");
        $I->fillField('contact',"98749855");
        $I->click('.fa.fa-location-arrow');
        $I->see('Admin Created Successfully ! ! ! !');
    }
    public function Testpages(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/admin/admin-list');
        $I->click('.btn.btn-secondary.bg-dark');

        $I->amGoingTo("print this filed");
        $I->fillField('name','hello');
        $I->attachFile('pics','img.jpg');
        $I->fillField('page','page');
        $I->seeResponseCodeIs(200);
        $I->selectOption('parent','03');
        $I->click('.text-success');
        $I->fillField('seo_title','test');
        $I->fillField('.form-control','form');
        $I->fillField('.form-control','seo');
        $I->click('.fa.fa-location-arrow');
        $I->click('.btn.btn-danger.btn-sm');

    } 
    }
