<?php
namespace OCA\DesktopCheck;
class Capabilities implements \OCP\Capabilities\ICapability {
 public function getCapabilities():array {
  return ['files'=>['locking'=>'1.0','api-feature-lock-type'=>'1.0'],'client_integration'=>['desktopcheck'=>['context-menu'=>[
    ['name'=>'Play audio','mimetype_filters'=>'audio/'],['name'=>'Read csv','mimetype_filters'=>'text/, text/csv']
  ]]]];
 }
}
