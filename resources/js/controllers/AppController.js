// import { ReservationSender } from "../models/ReservationSender.js";
import { CalendarManager } from '../views/CalendarManager.js';
import { Confirm } from '../views/Confirm.js';
import { ClipboardCopy } from '../views/ClipboardCopy.js';
import { SettingInputManager } from '../views/SettingInputManager.js';

export class AppController {
  constructor() {
    this.calendarManager = new CalendarManager();
    this.confirm = new Confirm();
    this.clipboardCopy = new ClipboardCopy();
    this.settingInputManager = new SettingInputManager();
  }

  run() {
    this.confirm.run();
    this.calendarManager.run();
    this.clipboardCopy.run();
    this.settingInputManager.run();
  }
}
