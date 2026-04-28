<?php 
    class ApiConsumer {
        private function api($endpoint, $method = 'GET', $postfields = []){
            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => "https://restcountries.com/v3.1/$endpoint",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS => 500,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => $method,
            ]);

            $response = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            if($err){
                echo "cUrl Error: $err";
                die(0);
            } else {
                return json_decode($response, true);
            }
        }

        public function getAllCountries(){
            $countries =  $this->api('all');
            $countries_name = [];

            foreach($countries as $country){
                $countries_name[] = $country['name']['common'];
            }

            return $countries_name;
        }

        public function getCountryByLanguage($language){
            $countries =  $this->api("lang/$language");
            $countries_name = [];

            foreach($countries as $country){
                $countries_name[] = $country['name']['common'];
            }
            sort($countries_name);

            return $countries_name;
        }

        public function getCountryByName($name){
            $country = $this->api("name/$name");
            return $country;
        }

        public function getCountryByCode($code){
            $country = $this->api("alpha/$code");   
            return $country['name']['common'];
        }

        public function getCountryByCurrency($currency){
            $country = $this->api("currency/$currency");
            return $country['name']['common'];
        }
    }