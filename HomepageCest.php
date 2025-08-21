<?php

class HomepageCest
{
    public function Search(AcceptanceTester $I)
    {    $I->amOnUrl("http://13.37.99.40/");
        $I->see('DESTINATIONS:');
        $I->selectOption('.search-input','7');    //value given in the Inspect 0,7,8
        $I->selectOption('activity','9');
        $I->selectOption('start_duration','8,15');
        $I->click('.btn-common.big-common');
        $I->see('CIME HIMALAYA');
       // $I->click('Destinations');
        

    }

    // tests
    public function Homebutton(AcceptanceTester $I)
    { $I->amOnUrl('http://13.37.99.40/');
        $I->see('CIME HIMALAYA');
        $I->click('.btn-common.big-common');
        $I->see('À PROPOS DE NOUS');   //aboutus page
    }

    public function Register(AcceptanceTester $I){
        $I->amOnUrl('http://13.37.99.40/');
        $I->see('AVIS VOYAGEURS');
        $I->click('.btn-common.big-common.white-btn');  //click register                Register button
        $I->see('RÉDIGER VOTRE AVIS');
        $I->fillField('//*[@id="inquiryForm"]/div[1]/div/div[1]/input','a');
        $I->fillField('name','Demo');
        $I->fillField('desc','dmeo');
        $I->attachFile('pics','sky.jpg');
        $I->click('.form-btn.btn-common');
        $I->see('Review Inserted Successfully');
    }

    public function Negativetest(AcceptanceTester $I){
        $I->amOnUrl('http://13.37.99.40/');
        $I->see('AVIS VOYAGEURS');
        $I->click('.btn-common.big-common.white-btn');  //click register
        $I->see('RÉDIGER VOTRE AVIS');
        $I->fillField('//*[@id="inquiryForm"]/div[1]/div/div[1]/input','a');
        $I->fillField('name','Demo');
        $I->fillField('desc','dmeo');
       // $I->attachFile('pics','sky.jpg');              
        $I->click('.form-btn.btn-common');
        $I->see('The pics field is required.');

}
public function review(AcceptanceTester $I){
    $I->amOnUrl('http://13.37.99.40/');
    $I->see('AVIS VOYAGEURS');
    $I->click('//*[@id="main-body"]/section[3]/div/div/div/div[2]/div[2]/a[1]');
    $I->see('Lionel Renou');
    $I->click('.btn-common.big-common.white-btn');  //click register
    $I->see('RÉDIGER VOTRE AVIS');
    $I->fillField('//*[@id="inquiryForm"]/div[1]/div/div[1]/input','a');
    $I->fillField('name','Demo');
    $I->fillField('desc','dmeo');
    $I->attachFile('pics','sky.jpg');              
    $I->click('.form-btn.btn-common');


}
public function ContactEnquiry(AcceptanceTester $I){
    $I->amOnUrl('http://13.37.99.40/');
    $I->click('//*[@id="main-body"]/section[5]/div/div/a');
    $I->see('CONTACTEZ-NOUS');
    $I->selectOption('package','47');
    $I->fillField('total_people','12');
    $I->fillField('name','test');
    $I->fillField('email','test@gmail.com');
    $I->fillField('phone','1234567890');
    $I->fillField('address','ktm');
    $I->fillField('arrival','04/08/2023');
    $I->fillField('departure','04/09/2023');
    $I->fillField('message','dmeo');
    $I->click('.form-btn.btn-common');


}

public function ContactEnquiryInvalid(AcceptanceTester $I){
    $I->amOnUrl('http://13.37.99.40/');
    $I->click('//*[@id="main-body"]/section[5]/div/div/a');
    $I->see('CONTACTEZ-NOUS');
    $I->selectOption('package','47');
    $I->fillField('total_people','12');
    $I->fillField('name','test');
   // $I->fillField('email','testgmail.com');
    $I->fillField('phone','1234567890');
    $I->fillField('address','ktm');
    $I->fillField('arrival','04/08/2023');
    $I->fillField('departure','04/09/2023');
    $I->fillField('message','dmeo');
    $I->click('.form-btn.btn-common');
    $I->see('The email field is required.');
}


            public function Subscribe(AcceptanceTester $I){
                $I->amOnPage('http://13.37.99.40/');
                $I->see('ABONNER');
                $I->fillField('subscriber_name','ajay');
                $I->fillField('subscriber_email','ajay@gmail.com');
                $I->click('//*[@id="main-body"]/footer/div[1]/div/div/div[6]/form/div[3]/button');
               // $I->see(' Subscribed');
 
 
           }




           public function SubscribeNegative(AcceptanceTester $I){
            $I->amOnPage('http://13.37.99.40/');
            $I->see('ABONNER');
            $I->fillField('subscriber_name','ajay');
            $I->fillField('subscriber_email','ajay@gmail.com');
            $I->click('//*[@id="main-body"]/footer/div[1]/div/div/div[6]/form/div[3]/button');
           // $I->see('Already existed');
        }
}


