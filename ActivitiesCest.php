<?php

use Helper\Acceptance;

class ActivitiesCest
{
    public function  Mustang(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/activities');
        $I->click('#main-header > div.nav-wrapper > div > div > div.navbar-custom.col-md-8.col-lg-10.multidropdown.col-2.mega-link > ul > li:nth-child(2) > ul > li:nth-child(1) > ul > a:nth-child(1)');
        $I->see('Treks en haut Mustang');     //actitivies a
        $I->click('//*[@id="main-body"]/section[2]/div/div/div/div[1]/a');
        $I->see('TREK EN HAUT MUSTANG');
        $I->click('//*[@id="sliders-container"]/div/div[2]/div/div/a[2]');
        $I->see('CUSTOMIZE TRIP');
        $I->fillField('name','ajay');
        $I->fillField('country','Nepal');
        $I->fillField('email','Ajay@gmail.com');
        $I->fillField('contact','984347835');
        $I->fillField('message','Hello test');
        $I->click('.btn-common.form-btn');
    }
       // $I->see('Successfully Submitted Your Data !!!');
       //for Negative Testing
public function Negativetesting(AcceptanceTester $I)
{
       $I->amOnUrl('http://13.37.99.40/customize_trip/trekking-de-haut-mustang');
       $I->see('CUSTOMIZE TRIP');
       $I->fillField('name','a1213');
       $I->fillField('country','Nepal');
       $I->fillField('email','Ajaygmail.com');
       $I->fillField('contact','12345678');
       $I->fillField('message','Hello test');
       $I->click('.btn-common.form-btn');
        $I->see('Please include an @');


    

//reservation mustang
       $I->amOnUrl('http://13.37.99.40/package/trekking-de-haut-mustang');
       $I->click('#sliders-container > div > div.col-xl-4.col-lg-5.details-overview-col.mt-4 > div > div > a.btn-1.mr-1.mb-0');    //Reservation
       $I->see('PAGE DE RÉSERVATION');
       $I->fillField('total_people','1');
       $I->fillField('name','ajay');
       $I->fillField('email','ajay@gmail.com');
       $I->fillField('phone','98348734');
       $I->fillField('arrival','04/18/2023');
       $I->fillField('departure','04/20/2023');
       $I->fillField('message','test');
       $I->click('booking');   //button
       $I->comment("confirmation message");
       $I->see('Merci');
    }

    // tests
    public function Downloadbutton(AcceptanceTester $I){
        $I->amOnUrl('http://13.37.99.40/package/trekking-de-haut-mustang#menu0');
       // $I->click('//*[@id="main-body"]/section[1]/div/div[2]/div/div[2]/div/div[2]/div/a[1]');      //download
        $I->click('//*[@id="main-body"]/section[1]/div/div[2]/div/div[2]/div/div[2]/div/a[2]');      //should redirect to contact us page
        $I->see('NOUS CONTACTER');
        $I->amOnUrl("http://13.37.99.40/contact-us");
        $I->see('NOUS CONTACTER');
        $I->fillField('name','hello');
        $I->fillField('country','NEpal');
        $I->fillField('email','example@gmail.com');
        $I->fillField('//*[@id="contactForm"]/div[2]/div[2]/input','Demo');
        $I->fillField('message','message');
        $I->click('.btn-common.form-btn');
        //$I->see('Successfully Submitted Your Data !!!');

    }

    public function Linksbutton(AcceptanceTester $I)
    {   $I->amOnUrl('http://13.37.99.40/package/trekking-de-haut-mustang#menu2');
        $I->click('//*[@id="main-body"]/section[1]/div/div[2]/div/div[1]/div[1]/div/div[1]/ul/li[2]/a');
        $I->click('//*[@id="main-body"]/section[1]/div/div[2]/div/div[1]/div[1]/div/div[1]/ul/li[3]/a');
        $I->click('//*[@id="main-body"]/section[1]/div/div[2]/div/div[1]/div[1]/div/div[1]/ul/li[4]/a');
        $I->click('//*[@id="main-body"]/section[1]/div/div[2]/div/div[1]/div[1]/div/div[1]/ul/li[5]/a');
        $I->click('//*[@id="main-body"]/section[1]/div/div[2]/div/div[1]/div[1]/div/div[1]/ul/li[6]/a');


    }
    public function subscribeMustang(AcceptanceTester $I){                          //subscribe
        $I->amOnUrl('http://13.37.99.40/package/trekking-de-haut-mustang');
        $I->see('DEMANDER DE RENSEIGNEMENTS');
        $I->fillField('name','test');
        $I->fillField('email','test1@gmail.com');
        $I->fillField('message','mess');
        $I->click('//*[@id="main-body"]/section[1]/div/div[2]/div/div[2]/div/div[3]/form/div[4]/button');
    }

    public function ReservationDate(AcceptanceTester $I){                              //Reservation Date
 
        $I->amOnUrl('http://13.37.99.40/package/trekking-de-haut-mustang');
        $I->see('DÉPART GARANTIE');
        $I->click('//*[@id="menu3"]/div/table/tbody/tr[1]/td[4]/a');
        $I->see('PAGE DE RÉSERVATION');
    }






    public function Activities1(AcceptanceTester $I){
        $I->amOnUrl('http://13.37.99.40/trekking');
        $I->click('//*[@id="main-header"]/div[3]/div/div/div[2]/ul/li[2]/ul/li[1]/ul/a[2]');   //actitivies b
        $I->see('Trekking hors des sentiers battus');
        $I->click('//*[@id="main-header"]/div[3]/div/div/div[2]/ul/li[2]/ul/li[1]/ul/a[3]');   // actitivies c
        $I->see('Treks Aventureux');
        $I->click('//*[@id="main-body"]/section[2]/div/div/div/div[1]/a');

        $I->amOnUrl('http://13.37.99.40/package/trek-du-circuit-du-dhaulagiri');
        $I->click('//*[@id="sliders-container"]/div/div[2]/div/div/a[2]');
        $I->see('NOUS CONTACTER');
        $I->fillField('name','hello');
        $I->fillField('country','NEpal');
        $I->fillField('email','example@gmail.com');
        $I->fillField('contact','92839444');
        $I->fillField('message','message');
        $I->click('.btn-common.form-btn');


    $I->amOnUrl("http://13.37.99.40/package/trek-du-circuit-du-dhaulagiri");
  
        $I->click('//*[@id="sliders-container"]/div/div[2]/div/div/a[1]');   //Reservation
        $I->see('PAGE DE RÉSERVATION');
        $I->fillField('total_people','1');
        $I->fillField('name','ajay');
        $I->fillField('email','ajay@gmail.com');
        $I->fillField('phone','98348734');
        $I->fillField('arrival','04/18/2023');
        $I->fillField('departure','04/20/2023');
        $I->fillField('message','test');
        $I->click('booking');   //button
        $I->comment("confirmation message");
        

    
        $I->amOnUrl('http://13.37.99.40/package/trek-du-circuit-du-dhaulagiri');   
        $I->click('//*[@id="sliders-container"]/div/div[2]/div/div/a[2]');   //Should redirect to customized page
        $I->see('CUSTOMIZE TRIP');
        $I->fillField('name','hello');
        $I->fillField('country','NEpal');
        $I->fillField('email','example@gmail.com');
        $I->fillField('contact','92839444');
        $I->fillField('message','message');
        $I->click('.btn-common.form-btn');
        
        $I->amOnUrl('http://13.37.99.40/trekking/everest-region');
        $I->click('//*[@id="main-header"]/div[3]/div/div/div[2]/ul/li[2]/ul/li[1]/ul/a[4]');   //Actitivies D
        $I->see('VOYAGE DISPONIBLES');




        

    }

    public Function Activities2(AcceptanceTester $I){      
        $I-> amOnUrl('http://13.37.99.40/activities');
        $I->click('//*[@id="main-header"]/div[3]/div/div/div[2]/ul/li[2]/ul/li[2]/ul/a[1]');
        $I->see('APERÇU');
        $I->click('//*[@id="sliders-container"]/div/div[2]/div/div/a[2]');
         $I->see('CUSTOMIZE TRIP');

       $I->fillField('name','hello');
        $I->fillField('country','NEpal');
        $I->fillField('email','example@gmail.com');
        $I->fillField('contact','92839444');
        $I->fillField('message','message');
        $I->click('.btn-common.form-btn');
    



    }

    public Function NegativetestforActivities2(AcceptanceTester $I){
        $I->amOnUrl('http://13.37.99.40/customize_trip/trek-du-camp-de-base-de-l-everest-et-ascension-du-lobuche-est-peak');
        $I->see('CUSTOMIZE TRIP');
        $I->fillField('name','hello');
        // $I->fillField('country','NEpal');
        $I->fillField('email','example@gmail.com');
        $I->fillField('contact','1234567890');
        $I->fillField('message','message');
        $I->click('.btn-common.form-btn');
        $I->see('The country field is required.');         //need research 

    
    }

    public function Activities2a(AcceptanceTester $I){

        $I->amOnUrl('http://13.37.99.40/package/trek-du-camp-de-base-de-l-everest-et-ascension-du-lobuche-est-peak');
        $I->click('//*[@id="sliders-container"]/div/div[2]/div/div/a[1]');
        $I->see('PAGE DE RÉSERVATION');
        $I->fillField('total_people','1');
        $I->fillField('name','ajay');
        $I->fillField('email','ajay@gmail.com');
        $I->fillField('phone','98348734');
        $I->fillField('arrival','04/18/2023');
        $I->fillField('departure','04/20/2023');
        $I->fillField('message','test');
        $I->click('booking');   //button
        $I->comment("confirmation message");

    }


    }


