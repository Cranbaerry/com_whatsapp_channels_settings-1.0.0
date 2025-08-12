<?php
/**
 * @version    CVS: 1.0.0
 * @package    Com_Whatsapp_channels_settings
 * @author     dreamztech <support@dreamztech.com.my>
 * @copyright  2025 dreamztech
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */
// No direct access
defined('_JEXEC') or die;

use \Joomla\CMS\HTML\HTMLHelper;
use \Joomla\CMS\Factory;
use \Joomla\CMS\Uri\Uri;
use \Joomla\CMS\Router\Route;
use \Joomla\CMS\Language\Text;
use \Joomla\CMS\Layout\LayoutHelper;
use \Joomla\CMS\Session\Session;
use \Joomla\CMS\User\UserFactoryInterface;

HTMLHelper::_('bootstrap.tooltip');
HTMLHelper::_('behavior.multiselect');
HTMLHelper::_('formbehavior.chosen', 'select');

$user       = Factory::getApplication()->getIdentity();
$userId     = $user->get('id');
$listOrder  = $this->state->get('list.ordering');
$listDirn   = $this->state->get('list.direction');
$canCreate  = $user->authorise('core.create', 'com_whatsapp_channels_settings') && file_exists(JPATH_COMPONENT . DIRECTORY_SEPARATOR . 'forms' . DIRECTORY_SEPARATOR . 'channelssettingsbossalertform.xml');
$canEdit    = $user->authorise('core.edit', 'com_whatsapp_channels_settings') && file_exists(JPATH_COMPONENT .  DIRECTORY_SEPARATOR . 'forms' . DIRECTORY_SEPARATOR . 'channelssettingsbossalertform.xml');
$canCheckin = $user->authorise('core.manage', 'com_whatsapp_channels_settings');
$canChange  = $user->authorise('core.edit.state', 'com_whatsapp_channels_settings');
$canDelete  = $user->authorise('core.delete', 'com_whatsapp_channels_settings');

// Import CSS
$wa = $this->document->getWebAssetManager();
$wa->useStyle('com_whatsapp_channels_settings.list');
?>

<div class="wc-wrapper">
	<div class="wc-header">
		<div class="wc-title">Manage Channel</div>
		<div class="wc-actions">
			<?php
			// Build channel options from current item set (unique values)
			$channelOptions = [];
			foreach ($this->items as $it) {
				if (!empty($it->channel) && !in_array($it->channel, $channelOptions, true)) {
					$channelOptions[] = $it->channel;
				}
			}
			$currentChannel = $this->state->get('filter.channel');
			?>
			<form method="get" action="" id="wcChannelFilterForm" class="wc-channel-form">
				<?php // Keep existing query vars except filter_channel so pagination/order not lost ?>
				<?php foreach (Joomla\CMS\Factory::getApplication()->input->getArray(['option'=>'cmd','view'=>'cmd','layout'=>'cmd','Itemid'=>'int','filter_order'=>'cmd','filter_order_Dir'=>'cmd']) as $k=>$v){ if($v!==''){?>
					<input type="hidden" name="<?php echo htmlspecialchars($k); ?>" value="<?php echo htmlspecialchars($v); ?>" />
				<?php }} ?>
				<select name="filter_channel" id="filter_channel" class="wc-select wc-channel-select" onchange="this.form.submit()">
					<option value="">All Channels</option>
					<?php foreach ($channelOptions as $opt): ?>
						<option value="<?php echo htmlspecialchars($opt); ?>" <?php echo ($opt === $currentChannel)?'selected':''; ?>><?php echo htmlspecialchars($opt); ?></option>
					<?php endforeach; ?>
				</select>
			</form>
			<button type="button" class="wc-btn wc-btn-primary" id="wcSaveBtn">Save</button>
		</div>
	</div>
	<ul class="wc-tabs">
		<li class="active">Boss Alert</li>
		<li>Test Mode</li>
		<li>Banned List</li>
		<li>Webhooks</li>
	</ul>
	<!-- <div class="wc-tabpanel-title">Boss Alert <span class="wc-info" title="Configuration for boss alert notification">i</span></div> -->

	<div class="wc-table-toolbar">
		<button type="button" class="wc-btn wc-btn-success" id="wcAddNewBtn">+ Add New</button>
	</div>

	<form action="<?php echo htmlspecialchars(Uri::getInstance()->toString()); ?>" method="post" name="adminForm" id="adminForm" class="wc-form">
		<div class="wc-table-wrapper">
			<table class="wc-table" id="channelssettingsbossalertList">
				<thead>
				<tr>
					<th style="width:25%">Number</th>
					<th>Receive Booking Notification</th>
					<th>Receive New Notification</th>
					<th>Receive Rate Limit Error Notification</th>
					<th>Boss Alert Is Response</th>
					<?php if ($canEdit || $canDelete): ?>
						<th style="width:50px"></th>
					<?php endif; ?>
				</tr>
				</thead>
				<tbody>
				<?php foreach ($this->items as $i => $item) : ?>
					<?php $canEdit = $user->authorise('core.edit', 'com_whatsapp_channels_settings'); ?>
					<tr>
						<td>
							<div class="wc-number-name">Item #<?php echo (int)$item->id; ?></div>
							<div class="wc-number-phone">Channel: <?php echo htmlspecialchars($item->channel); ?></div>
						</td>
						<td><?php echo $item->receivebookingnotification ? '<span class="wc-check"></span>' : ''; ?></td>
						<td><?php echo $item->receivenewleadnotification ? '<span class="wc-check"></span>' : ''; ?></td>
						<td><?php echo $item->receiveratelimiterrornotification ? '<span class="wc-check"></span>' : ''; ?></td>
						<td><?php echo $item->bossalertisresponse ? '<span class="wc-check"></span>' : ''; ?></td>
						<?php if ($canEdit || $canDelete): ?>
							<td><span class="wc-delete" title="Delete" data-id="<?php echo (int)$item->id; ?>">&times;</span></td>
						<?php endif; ?>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<input type="hidden" name="task" value=""/>
		<input type="hidden" name="boxchecked" value="0"/>
		<input type="hidden" name="filter_order" value=""/>
		<input type="hidden" name="filter_order_Dir" value=""/>
		<?php echo HTMLHelper::_('form.token'); ?>
	</form>

	<div class="pagination" style="margin-top:20px;">
		<?php echo $this->pagination->getPagesLinks(); ?>
	</div>
</div>

<!-- Modal -->
<div id="wcCreateModal" class="wc-modal" style="display:none" aria-hidden="true">
	<div class="wc-modal-backdrop"></div>
	<div class="wc-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="wcModalTitle">
		<div class="wc-modal-header">
			<div id="wcModalTitle">Create Contact</div>
			<button type="button" class="wc-modal-close" id="wcModalClose">&times;</button>
		</div>
		<div class="wc-modal-body">
			<form id="wcCreateForm">
				<label class="wc-field-label">Name<span class="wc-required">*</span></label>
				<input type="text" name="name" class="wc-input" required />
				<label class="wc-field-label" style="margin-top:14px;">Contact No<span class="wc-required">*</span></label>
				<div class="wc-phone-row">
					<select name="countryCode" class="wc-select" style="max-width:110px;">
						<option value="60">🇲🇾 60</option>
						<option value="65">🇸🇬 65</option>
						<option value="62">🇮🇩 62</option>
					</select>
					<input type="text" name="phone" class="wc-input" placeholder="Phone number" required />
				</div>
				<div class="wc-checkboxes">
					<label class="wc-checkbox"> <input type="checkbox" name="receive_booking" checked /> <span>Receive Booking Notification</span></label>
					<label class="wc-checkbox"> <input type="checkbox" name="receive_new" /> <span>Receive New Notification</span></label>
					<label class="wc-checkbox"> <input type="checkbox" name="receive_rate" /> <span>Receive Rate Limit Error Notification</span></label>
				</div>
				<div class="wc-modal-footer">
					<button type="button" class="wc-btn" id="wcModalCancel">Cancel</button>
					<button type="submit" class="wc-btn wc-btn-success" id="wcCreateSubmit">Create</button>
				</div>
			</form>
		</div>
	</div>
</div>

<style>
/* Basic modern styles to mimic provided design */
.wc-wrapper{font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;max-width:100%;background:#f8fafe;padding:10px 20px;}
.wc-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;}
.wc-title{font-size:20px;font-weight:600;color:#141e3e;}
.wc-actions{display:flex;gap:8px;}
.wc-tabs{list-style:none;display:flex;gap:40px;padding:0;margin:0 0 20px;border-bottom:1px solid #e4e9f1;}
.wc-tabs li{padding:8px 0;font-weight:500;cursor:pointer;color:#555;position:relative;}
.wc-tabs li.active{color:#111;}
.wc-tabs li.active:after{content:"";position:absolute;left:0;right:0;bottom:-1px;height:2px;background:#0d6efd;border-radius:2px;}
.wc-tabpanel-title{font-weight:600;margin:5px 0 12px;font-size:14px;}
.wc-info{display:inline-block;width:16px;height:16px;background:#d9e3f5;color:#333;font-size:11px;line-height:16px;text-align:center;border-radius:50%;cursor:help;margin-left:4px;}
.wc-table-toolbar{text-align:right;margin-bottom:12px;}
.wc-btn{border:0;border-radius:4px;background:#e5e9ef;color:#111;padding:8px 16px;font-size:13px;font-weight:500;cursor:pointer;transition:.15s;}
.wc-btn:hover{background:#d5dbe3;}
.wc-btn-success{background:#06c167;color:#fff;}
.wc-btn-success:hover{background:#05a758;}
.wc-btn-primary{background:#0d6efd;color:#fff;}
.wc-btn-primary:hover{background:#0a58ca;}
.wc-table-wrapper{background:#fff;border:1px solid #e1e7ef;border-radius:6px;overflow:hidden;}
.wc-table{width:100%;border-collapse:collapse;}
.wc-table thead{background:#e9eef5;font-size:13px;text-transform:none;color:#222;}
.wc-table th,.wc-table td{padding:18px 30px;text-align:left;vertical-align:middle;font-size:13px;}
.wc-table tbody tr{background:#fff;border-top:1px solid #f0f3f7;}
.wc-table tbody tr:nth-child(2n){background:#fcfdff;}
.wc-number-name{font-weight:600;color:#0f172a;}
.wc-number-phone{font-size:12px;color:#64748b;margin-top:2px;}
.wc-check{display:inline-block;width:22px;height:22px;background:#06c167;border-radius:50%;position:relative;}
.wc-check:after{content:"";position:absolute;top:4px;left:7px;width:6px;height:11px;border:2px solid #fff;border-top:0;border-left:0;transform:rotate(45deg);}
.wc-delete{font-size:18px;color:#999;cursor:pointer;}
.wc-delete:hover{color:#ff4d4f;}
/* Modal */
.wc-modal-backdrop{position:fixed;inset:0;background:rgba(30,41,59,.55);backdrop-filter:blur(2px);}
.wc-modal{position:fixed;top:0;left:0;width:100%;height:100%;z-index:1200;}
.wc-modal-dialog{position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;width:500px;max-width:92%;border-radius:8px;box-shadow:0 20px 40px -8px rgba(0,0,0,.2);display:flex;flex-direction:column;}
.wc-modal-header{display:flex;justify-content:space-between;align-items:center;padding:16px 20px;font-weight:600;font-size:15px;border-bottom:1px solid #eef2f7;}
.wc-modal-close{background:none;border:0;font-size:26px;line-height:1;padding:0 4px;cursor:pointer;color:#777;}
.wc-modal-close:hover{color:#111;}
.wc-modal-body{padding:18px 22px;overflow:auto;}
.wc-field-label{font-size:13px;font-weight:600;display:block;margin-bottom:4px;}
.wc-required{color:#ff4d4f;margin-left:2px;}
.wc-input,.wc-select{width:100%;padding:10px 12px;border:1px solid #cfd8e3;border-radius:5px;font-size:13px;background:#fff;}
.wc-input:focus,.wc-select:focus{outline:0;border-color:#0d6efd;box-shadow:0 0 0 2px rgba(13,110,253,.15);}
.wc-phone-row{display:flex;gap:8px;}
.wc-checkboxes{display:flex;flex-direction:column;gap:10px;margin-top:18px;}
.wc-checkbox{font-size:13px;display:flex;align-items:center;gap:8px;cursor:pointer;}
.wc-checkbox input{width:16px;height:16px;margin:0;}
.wc-modal-footer{display:flex;justify-content:flex-end;gap:10px;margin-top:24px;}
@media (max-width:640px){.wc-table th,.wc-table td{padding:12px 14px;} .wc-modal-dialog{width:94%;}}
</style>

<script>
// Helper to toggle modal
function wcOpenModal(){jQuery('#wcCreateModal').show();}
function wcCloseModal(){jQuery('#wcCreateModal').hide();}
jQuery(function($){
	$('#wcAddNewBtn').on('click', wcOpenModal);
	$('#wcModalClose,#wcModalCancel').on('click', wcCloseModal);
	$(document).on('click', function(e){ if($(e.target).is('.wc-modal-backdrop')) wcCloseModal(); });

	// Dummy save
	$('#wcSaveBtn').on('click', function(){
		alert('Dummy save triggered. Implement actual save logic.');
	});

	// Delete existing/dynamic rows (client side only)
	$('#channelssettingsbossalertList').on('click','.wc-delete', function(){
		if(confirm('Delete this row? (Client side only)')){
			$(this).closest('tr').remove();
		}
	});

	// Create form submit (dummy ajax)
	$('#wcCreateForm').on('submit', function(e){
		e.preventDefault();
		var form = $(this);
		var data = form.serializeArray().reduce(function(obj, item){obj[item.name]=item.value; return obj;}, {});
		data.receive_booking = form.find('input[name="receive_booking"]').prop('checked');
		data.receive_new = form.find('input[name="receive_new"]').prop('checked');
		data.receive_rate = form.find('input[name="receive_rate"]').prop('checked');

		// Simulate AJAX
		$('#wcCreateSubmit').prop('disabled', true).text('Creating...');
		setTimeout(function(){
			var phoneDisplay = '+' + data.countryCode + ' ' + data.phone;
			var row = '<tr>' +
				'<td><div class="wc-number-name">'+$('<div/>').text(data.name).html()+'</div><div class="wc-number-phone">'+$('<div/>').text(phoneDisplay).html()+'</div></td>' +
				'<td>'+(data.receive_booking?'<span class="wc-check"></span>':'')+'</td>' +
				'<td>'+(data.receive_new?'<span class="wc-check"></span>':'')+'</td>' +
				'<td>'+(data.receive_rate?'<span class="wc-check"></span>':'')+'</td>' +
				'<td></td>' +
				'<td><span class="wc-delete" title="Delete">&times;</span></td>' +
				'</tr>';
			$('#channelssettingsbossalertList tbody').prepend(row);
			form[0].reset();
			form.find('input[name="receive_booking"]').prop('checked', true);
			$('#wcCreateSubmit').prop('disabled', false).text('Create');
			wcCloseModal();
		}, 700);
	});
});
</script>

<?php
	if($canDelete) {
		$wa->addInlineScript("
			jQuery(document).ready(function () {
				jQuery('.delete-button').click(deleteItem);
			});

			function deleteItem() {

				if (!confirm(\"" . Text::_('COM_WHATSAPP_CHANNELS_SETTINGS_DELETE_MESSAGE') . "\")) {
					return false;
				}
			}
		", [], [], ["jquery"]);
	}
?>