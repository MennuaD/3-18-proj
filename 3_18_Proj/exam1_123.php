<?php
                
                function gen123($maxCT = 95){
                    $modCT = $_GET["mod"] ?? false;
                    if($modCT != false){
                    for($count = 0; $count <= $maxCT; $count++){
                        if($count % $modCT == 0 && $count >= $modCT){
                            echo "<div class = 'grid-item', style='background-color: #07c0b6 '> $count </div> ";
                        }else{
                            echo "<div class = 'grid-item'> $count </div> ";
                        }
                    }
                    }else{
                    for($count = 0; $count <= $maxCT; $count++){
                        echo "<div class = 'grid-item'> $count </div> ";
                    }
                    }
                }
                
                function _main(){
                    $maxCT = $_GET["count"] ?? 100;
                    if($maxCT >= 100){
                        $maxCT = 100;
                    }
                    gen123($maxCT);
                }

                _main();
                ?>