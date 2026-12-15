<?php
namespace OCA\DesktopCheck;
class Plugin extends \Sabre\DAV\ServerPlugin {
 public function initialize(\Sabre\DAV\Server $server):void {
  $server->on('propFind', function(\Sabre\DAV\PropFind $p, \Sabre\DAV\INode $node){
   if ($node->getName() !== 'sample.eml' || !file_exists('/tmp/editor-on')) return;
   foreach (['lock'=>'1','lock-owner'=>'tester','lock-owner-type'=>'1','lock-owner-displayname'=>'Alice','lock-owner-editor'=>'text','lock-time'=>time(),'lock-timeout'=>3600] as $key=>$value) {
    $p->set('{http://nextcloud.org/ns}'.$key, (string)$value);
   }
  }, 5);
 }
}
