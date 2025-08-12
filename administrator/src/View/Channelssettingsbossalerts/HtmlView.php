<?php
/**
 * @version    CVS: 1.0.0
 * @package    Com_Whatsapp_channels_settings
 * @author     dreamztech <support@dreamztech.com.my>
 * @copyright  2025 dreamztech
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Comwhatsappchannelssettings\Component\Whatsapp_channels_settings\Administrator\View\Channelssettingsbossalerts;
// No direct access
defined('_JEXEC') or die;

use \Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use \Comwhatsappchannelssettings\Component\Whatsapp_channels_settings\Administrator\Helper\Whatsapp_channels_settingsHelper;
use \Joomla\CMS\Toolbar\Toolbar;
use \Joomla\CMS\Toolbar\ToolbarHelper;
use \Joomla\CMS\Language\Text;
use \Joomla\Component\Content\Administrator\Extension\ContentComponent;
use \Joomla\CMS\Form\Form;
use \Joomla\CMS\HTML\Helpers\Sidebar;
/**
 * View class for a list of Channelssettingsbossalerts.
 *
 * @since  1.0.0
 */
class HtmlView extends BaseHtmlView
{
	protected $items;

	protected $pagination;

	protected $state;

	/**
	 * Display the view
	 *
	 * @param   string  $tpl  Template name
	 *
	 * @return void
	 *
	 * @throws Exception
	 */
	public function display($tpl = null)
	{
		$this->state = $this->get('State');
		$this->items = $this->get('Items');
		$this->pagination = $this->get('Pagination');
		$this->filterForm = $this->get('FilterForm');
		$this->activeFilters = $this->get('ActiveFilters');

		// Check for errors.
		if (count($errors = $this->get('Errors')))
		{
			throw new \Exception(implode("\n", $errors));
		}

		$this->addToolbar();

		$this->sidebar = Sidebar::render();
		parent::display($tpl);
	}

	/**
	 * Add the page title and toolbar.
	 *
	 * @return  void
	 *
	 * @since   1.0.0
	 */
	protected function addToolbar()
	{
		$state = $this->get('State');
		$canDo = Whatsapp_channels_settingsHelper::getActions();

		ToolbarHelper::title(Text::_('COM_WHATSAPP_CHANNELS_SETTINGS_TITLE_CHANNELSSETTINGSBOSSALERTS'), "generic");

		$toolbar = Toolbar::getInstance('toolbar');

		// Check if the form exists before showing the add/edit buttons
		$formPath = JPATH_COMPONENT_ADMINISTRATOR . '/src/View/Channelssettingsbossalerts';

		if (file_exists($formPath))
		{
			if ($canDo->get('core.create'))
			{
				$toolbar->addNew('channelssettingsbossalert.add');
			}
		}

		if ($canDo->get('core.edit.state'))
		{
			$dropdown = $toolbar->dropdownButton('status-group')
				->text('JTOOLBAR_CHANGE_STATUS')
				->toggleSplit(false)
				->icon('fas fa-ellipsis-h')
				->buttonClass('btn btn-action')
				->listCheck(true);

			$childBar = $dropdown->getChildToolbar();

			if (isset($this->items[0]->state))
			{
				$childBar->publish('channelssettingsbossalerts.publish')->listCheck(true);
				$childBar->unpublish('channelssettingsbossalerts.unpublish')->listCheck(true);
				$childBar->archive('channelssettingsbossalerts.archive')->listCheck(true);
			}
			elseif (isset($this->items[0]))
			{
				// If this component does not use state then show a direct delete button as we can not trash
				$toolbar->delete('channelssettingsbossalerts.delete')
				->text('JTOOLBAR_EMPTY_TRASH')
				->message('JGLOBAL_CONFIRM_DELETE')
				->listCheck(true);
			}

			$childBar->standardButton('duplicate')
				->text('JTOOLBAR_DUPLICATE')
				->icon('fas fa-copy')
				->task('channelssettingsbossalerts.duplicate')
				->listCheck(true);

			if (isset($this->items[0]->checked_out))
			{
				$childBar->checkin('channelssettingsbossalerts.checkin')->listCheck(true);
			}

			if (isset($this->items[0]->state))
			{
				$childBar->trash('channelssettingsbossalerts.trash')->listCheck(true);
			}
		}

		

		// Show trash and delete for components that uses the state field
		if (isset($this->items[0]->state))
		{

			if ($this->state->get('filter.state') == ContentComponent::CONDITION_TRASHED && $canDo->get('core.delete'))
			{
				$toolbar->delete('channelssettingsbossalerts.delete')
					->text('JTOOLBAR_EMPTY_TRASH')
					->message('JGLOBAL_CONFIRM_DELETE')
					->listCheck(true);
			}
		}

		if ($canDo->get('core.admin'))
		{
			$toolbar->preferences('com_whatsapp_channels_settings');
		}

		// Set sidebar action
		Sidebar::setAction('index.php?option=com_whatsapp_channels_settings&view=channelssettingsbossalerts');
	}
	
	/**
	 * Method to order fields 
	 *
	 * @return void 
	 */
	protected function getSortFields()
	{
		return array(
			'a.`id`' => Text::_('JGRID_HEADING_ID'),
			'a.`state`' => Text::_('JSTATUS'),
			'a.`ordering`' => Text::_('JGRID_HEADING_ORDERING'),
			'a.`receivebookingnotification`' => Text::_('COM_WHATSAPP_CHANNELS_SETTINGS_CHANNELSSETTINGSBOSSALERTS_RECEIVEBOOKINGNOTIFICATION'),
			'a.`receivenewleadnotification`' => Text::_('COM_WHATSAPP_CHANNELS_SETTINGS_CHANNELSSETTINGSBOSSALERTS_RECEIVENEWLEADNOTIFICATION'),
			'a.`receiveratelimiterrornotification`' => Text::_('COM_WHATSAPP_CHANNELS_SETTINGS_CHANNELSSETTINGSBOSSALERTS_RECEIVERATELIMITERRORNOTIFICATION'),
			'a.`bossalertisresponse`' => Text::_('COM_WHATSAPP_CHANNELS_SETTINGS_CHANNELSSETTINGSBOSSALERTS_BOSSALERTISRESPONSE'),
		);
	}

	/**
	 * Check if state is set
	 *
	 * @param   mixed  $state  State
	 *
	 * @return bool
	 */
	public function getState($state)
	{
		return isset($this->state->{$state}) ? $this->state->{$state} : false;
	}
}
