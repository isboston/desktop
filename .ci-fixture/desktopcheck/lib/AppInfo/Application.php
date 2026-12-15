<?php
namespace OCA\DesktopCheck\AppInfo;
use OCP\AppFramework\Bootstrap\{IBootstrap,IBootContext,IRegistrationContext};
class Application extends \OCP\AppFramework\App implements IBootstrap {
 public function __construct(){parent::__construct('desktopcheck');}
 public function register(IRegistrationContext $context):void{$context->registerCapability(\OCA\DesktopCheck\Capabilities::class);}
 public function boot(IBootContext $context):void{}
}
