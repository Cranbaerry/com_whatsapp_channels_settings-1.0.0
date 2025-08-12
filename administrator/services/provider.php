<?php
/**
 * @version    CVS: 1.0.0
 * @package    Com_Whatsapp_channels_settings
 * @author     dreamztech <support@dreamztech.com.my>
 * @copyright  2025 dreamztech
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Categories\CategoryFactoryInterface;
use Joomla\CMS\Component\Router\RouterFactoryInterface;
use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\Service\Provider\CategoryFactory;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\MVCFactory;
use Joomla\CMS\Extension\Service\Provider\RouterFactory;
use Joomla\CMS\HTML\Registry;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Comwhatsappchannelssettings\Component\Whatsapp_channels_settings\Administrator\Extension\Whatsapp_channels_settingsComponent;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;


/**
 * The Whatsapp_channels_settings service provider.
 *
 * @since  1.0.0
 */
return new class implements ServiceProviderInterface
{
	/**
	 * Registers the service provider with a DI container.
	 *
	 * @param   Container  $container  The DI container.
	 *
	 * @return  void
	 *
	 * @since   1.0.0
	 */
	public function register(Container $container)
	{

		$container->registerServiceProvider(new CategoryFactory('\\Comwhatsappchannelssettings\\Component\\Whatsapp_channels_settings'));
		$container->registerServiceProvider(new MVCFactory('\\Comwhatsappchannelssettings\\Component\\Whatsapp_channels_settings'));
		$container->registerServiceProvider(new ComponentDispatcherFactory('\\Comwhatsappchannelssettings\\Component\\Whatsapp_channels_settings'));
		$container->registerServiceProvider(new RouterFactory('\\Comwhatsappchannelssettings\\Component\\Whatsapp_channels_settings'));

		$container->set(
			ComponentInterface::class,
			function (Container $container)
			{
				$component = new Whatsapp_channels_settingsComponent($container->get(ComponentDispatcherFactoryInterface::class));

				$component->setRegistry($container->get(Registry::class));
				$component->setMVCFactory($container->get(MVCFactoryInterface::class));
				$component->setCategoryFactory($container->get(CategoryFactoryInterface::class));
				$component->setRouterFactory($container->get(RouterFactoryInterface::class));

				return $component;
			}
		);
	}
};
