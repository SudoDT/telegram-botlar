import sqlite3
from datetime import datetime, timedelta
from aiogram import Bot, Dispatcher, types
from aiogram.enums import ParseMode
from aiogram.filters import Command
from aiogram.types import (
    InlineKeyboardMarkup, 
    InlineKeyboardButton,
    ChatPermissions
)
from aiogram.fsm.storage.memory import MemoryStorage
from aiogram.fsm.state import State, StatesGroup
from aiogram.fsm.context import FSMContext
from aiogram.client.default import DefaultBotProperties
import asyncio
import logging

# Logging konfiguratsiyasi
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

# Bot konfiguratsiyasi
BOT_TOKEN = 'bttokeni' #bottokeni yoziladi
ADMIN_ID = 1111111111  # O'z admin IDingizni qo'ying
CHANNEL_USERNAME = '@EducationCoders'

# Ma'lumotlar bazasi
conn = sqlite3.connect('bot_database.db', check_same_thread=False)
cursor = conn.cursor()

# Jadval yaratish
cursor.execute('''
CREATE TABLE IF NOT EXISTS users (
    user_id INTEGER PRIMARY KEY,
    username TEXT,
    first_name TEXT,
    last_name TEXT,
    join_date TEXT
)
''')

cursor.execute('''
CREATE TABLE IF NOT EXISTS groups (
    group_id INTEGER PRIMARY KEY,
    title TEXT,
    username TEXT,
    required_members INTEGER DEFAULT 0,
    created_at TEXT,
    welcome_message TEXT DEFAULT 'Xush kelibsiz {user}!'
)
''')

cursor.execute('''
CREATE TABLE IF NOT EXISTS members_count (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    group_id INTEGER,
    count INTEGER DEFAULT 0,
    UNIQUE(user_id, group_id))
''')

cursor.execute('''
CREATE TABLE IF NOT EXISTS privileged_users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    group_id INTEGER,
    granted_by INTEGER,
    granted_at TEXT,
    UNIQUE(user_id, group_id))
''')

cursor.execute('''
CREATE TABLE IF NOT EXISTS muted_users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    group_id INTEGER,
    muted_until TEXT,
    UNIQUE(user_id, group_id))
''')

conn.commit()

# Botni ishga tushirish
bot = Bot(token=BOT_TOKEN, default=DefaultBotProperties(parse_mode=ParseMode.HTML))
storage = MemoryStorage()
dp = Dispatcher(storage=storage)

class AdminStates(StatesGroup):
    waiting_for_user = State()
    waiting_for_member_count = State()
    waiting_for_welcome_message = State()

# Yordamchi funksiyalar
async def get_user_count(user_id: int, group_id: int) -> int:
    try:
        cursor.execute(
            'SELECT count FROM members_count WHERE user_id = ? AND group_id = ?',
            (user_id, group_id))
        result = cursor.fetchone()
        return result[0] if result else 0
    except Exception as e:
        logger.error(f"Error getting user count: {e}")
        return 0

async def is_privileged(user_id: int, group_id: int) -> bool:
    try:
        cursor.execute(
            'SELECT 1 FROM privileged_users WHERE user_id = ? AND group_id = ?',
            (user_id, group_id))
        return bool(cursor.fetchone())
    except Exception as e:
        logger.error(f"Error checking privilege: {e}")
        return False

async def is_admin(user_id: int, chat_id: int) -> bool:
    try:
        member = await bot.get_chat_member(chat_id, user_id)
        return member.status in ['administrator', 'creator']
    except Exception as e:
        logger.error(f"Error checking admin status: {e}")
        return False

async def mute_user(chat_id: int, user_id: int, minutes: int = 5) -> bool:
    if await is_admin(user_id, chat_id) or await is_privileged(user_id, chat_id):
        return False
    
    try:
        mute_until = datetime.now() + timedelta(minutes=minutes)
        cursor.execute(
            'INSERT OR REPLACE INTO muted_users (user_id, group_id, muted_until) '
            'VALUES (?, ?, ?)',
            (user_id, chat_id, mute_until.isoformat()))
        conn.commit()
        
        await bot.restrict_chat_member(
            chat_id,
            user_id,
            permissions=ChatPermissions(
                can_send_messages=False,
                can_send_media_messages=False,
                can_send_polls=False,
                can_send_other_messages=False,
                can_add_web_page_previews=False,
                can_change_info=False,
                can_invite_users=True,
                can_pin_messages=False),
            until_date=int(mute_until.timestamp()))
        return True
    except Exception as e:
        logger.error(f"Error muting user: {e}")
        return False

async def unmute_user(chat_id: int, user_id: int) -> bool:
    try:
        cursor.execute(
            'DELETE FROM muted_users WHERE user_id = ? AND group_id = ?',
            (user_id, chat_id))
        conn.commit()
        
        await bot.restrict_chat_member(
            chat_id,
            user_id,
            permissions=ChatPermissions(
                can_send_messages=True,
                can_send_media_messages=True,
                can_send_polls=True,
                can_send_other_messages=True,
                can_add_web_page_previews=True,
                can_change_info=False,
                can_invite_users=True,
                can_pin_messages=False))
        return True
    except Exception as e:
        logger.error(f"Error unmuting user: {e}")
        return False

async def delete_message_with_delay(message: types.Message, delay: int = 120):
    await asyncio.sleep(delay)
    try:
        await message.delete()
    except Exception as e:
        logger.error(f"Error deleting message: {e}")

# Komandalar
@dp.message(Command("start"))
async def start_command(message: types.Message):
    user = message.from_user
    chat = message.chat
    
    try:
        cursor.execute(
            'INSERT OR IGNORE INTO users (user_id, username, first_name, last_name, join_date) '
            'VALUES (?, ?, ?, ?, ?)',
            (user.id, user.username, user.first_name, user.last_name, datetime.now().isoformat()))
        
        if chat.type in ['group', 'supergroup']:
            cursor.execute(
                'INSERT OR IGNORE INTO groups (group_id, title, username, created_at) '
                'VALUES (?, ?, ?, ?)',
                (chat.id, chat.title, chat.username, datetime.now().isoformat()))
        
        buttons = [[
            InlineKeyboardButton(
                text="➕ Guruhga qo'shish", 
                url=f"https://t.me/{(await bot.get_me()).username}?startgroup=new")
        ]]
        keyboard = InlineKeyboardMarkup(inline_keyboard=buttons)
        
        await message.reply(
            f"🤖 Botga xush kelibsiz, {user.mention_html()}!\n\n"
            "📊 - Men Guruhga kim qancha odam qo'shganligini aytib beruvchi botman.\n\n"
            "✅ - Bot orqali siz guruhingizga istagancha odam yigʻib olasiz.\n\n"
            "❗- /help - buyrug‘i orqali bot buyruqlari haqida ma'lumot olishingiz mumkin!\n\n"
            "⚠️ Bot to'g'ri ishlashi uchun ADMIN huquqini berishingiz kerak",
            disable_web_page_preview=True,
            reply_markup=keyboard)
    except Exception as e:
        logger.error(f"Error in start command: {e}")
        await message.reply("⚠️ Xatolik yuz berdi. Iltimos, qayta urunib ko'ring.")

@dp.message(Command("help"))
async def help_command(message: types.Message):
    help_text = (
        "🤖 <b>Bot buyruqlari:</b>\n\n"
        "/start - Botni ishga tushirish\n"
        "/help - Yordam menyusi\n"
        "/stats - O'z statistikangizni ko'rish\n"
        "/top - Guruhdagi eng faol qo'shuvchilar\n"
        "/id - O'z ID raqamingizni olish\n\n"
        "<b>Admin buyruqlari:</b>\n"
        "/add [son] - Majburiy qo'shish sonini o'rnatish\n"
        "/grant_privilege - Imtiyoz berish\n"
        "/revoke_privilege - Imtiyozni olib tashlash\n"
        "/mute [vaqt] - Foydalanuvchini mute qilish\n"
        "/unmute - Foydalanuvchidan muteni olib tashlash\n"
        "/set_welcome [matn] - Xush kelibsiz xabarini o'zgartirish"
    )
    await message.reply(help_text)

@dp.message(Command("id"))
async def id_command(message: types.Message):
    user = message.from_user
    chat = message.chat
    
    text = f"🆔 <b>ID ma'lumotlari:</b>\n\n"
    text += f"👤 <b>Sizning ID:</b> <code>{user.id}</code>\n"
    
    if chat.type in ['group', 'supergroup']:
        text += f"👥 <b>Guruh ID:</b> <code>{chat.id}</code>\n"
    
    await message.reply(text)

@dp.message(Command("stats"))
async def stats_command(message: types.Message):
    user = message.from_user
    chat = message.chat
    
    if chat.type not in ['group', 'supergroup']:
        await message.reply("Bu buyruq faqat guruhlarda ishlaydi!")
        return
    
    try:
        count = await get_user_count(user.id, chat.id)
        await message.reply(f"📊 Siz bu guruhga {count} ta odam qo'shgansiz.")
    except Exception as e:
        logger.error(f"Error in stats command: {e}")
        await message.reply("⚠️ Statistikani olishda xatolik yuz berdi.")

@dp.message(Command("top"))
async def top_command(message: types.Message):
    chat = message.chat
    
    if chat.type not in ['group', 'supergroup']:
        await message.reply("Bu buyruq faqat guruhlarda ishlaydi!")
        return
    
    try:
        cursor.execute(
            'SELECT user_id, count FROM members_count '
            'WHERE group_id = ? ORDER BY count DESC LIMIT 10',
            (chat.id,))
        top_users = cursor.fetchall()
        
        if not top_users:
            await message.reply("❌ Hali hech qanday statistikalar mavjud emas!")
            return
        
        text = "🏆 <b>Eng ko'p odam qo'shganlar:</b>\n\n"
        for idx, (user_id, count) in enumerate(top_users, 1):
            try:
                user = await bot.get_chat_member(chat.id, user_id)
                name = user.user.full_name
                mention = user.user.mention_html()
            except:
                name = f"Foydalanuvchi {user_id}"
                mention = name
            
            text += f"{idx}. {mention} - {count} ta\n"
        
        await message.reply(text)
    except Exception as e:
        logger.error(f"Error in top command: {e}")
        await message.reply("⚠️ Top foydalanuvchilarni olishda xatolik yuz berdi.")

@dp.message(Command("add"))
async def set_required_members(message: types.Message):
    chat = message.chat
    user = message.from_user
    
    if not await is_admin(user.id, chat.id):
        await message.reply("❌ Bu buyruq faqat adminlar uchun!")
        return
    
    args = message.text.split()
    
    if len(args) < 2:
        try:
            cursor.execute(
                'SELECT required_members FROM groups WHERE group_id = ?',
                (chat.id,))
            group = cursor.fetchone()
            
            if not group:
                cursor.execute(
                    'INSERT INTO groups (group_id, title, username, required_members, created_at) '
                    'VALUES (?, ?, ?, ?, ?)',
                    (chat.id, chat.title, chat.username, 0, datetime.now().isoformat()))
                conn.commit()
                current = 0
            else:
                current = group[0]
            
            buttons = [
                [
                    InlineKeyboardButton(text="0", callback_data="set_req_0"),
                    InlineKeyboardButton(text="1", callback_data="set_req_1"),
                    InlineKeyboardButton(text="3", callback_data="set_req_3"),
                    InlineKeyboardButton(text="5", callback_data="set_req_5")
                ],
                [
                    InlineKeyboardButton(text="10", callback_data="set_req_10"),
                    InlineKeyboardButton(text="20", callback_data="set_req_20"),
                    InlineKeyboardButton(text="50", callback_data="set_req_50"),
                    InlineKeyboardButton(text="100", callback_data="set_req_100")
                ],
                [InlineKeyboardButton(text="❌ O'chirish", callback_data="set_req_0")]
            ]
            keyboard = InlineKeyboardMarkup(inline_keyboard=buttons)
            
            await message.reply(
                f"🔢 Majburiy a'zolar sonini tanlang (hozir: {current}):",
                reply_markup=keyboard)
        except Exception as e:
            logger.error(f"Error in add command: {e}")
            await message.reply("⚠️ Sozlamalarni olishda xatolik yuz berdi.")
        return
    
    try:
        num = int(args[1])
        if num < 0:
            raise ValueError
        
        cursor.execute(
            'INSERT OR REPLACE INTO groups (group_id, title, username, required_members, created_at) '
            'VALUES (?, ?, ?, ?, ?)',
            (chat.id, chat.title, chat.username, num, datetime.now().isoformat()))
        conn.commit()
        
        if num > 0:
            await message.reply(
                f"✅ Endi {chat.title} guruhiga yozish uchun {num} ta odam qo'shgan bo'lishi kerak")
        else:
            await message.reply("✅ Majburiy a'zolik o'chirildi")
            
    except ValueError:
        await message.reply("❌ Noto'g'ri format! Misol uchun: /add 5")

@dp.callback_query(lambda c: c.data.startswith('set_req_'))
async def set_req_callback(callback_query: types.CallbackQuery):
    chat = callback_query.message.chat
    user = callback_query.from_user
    
    if not await is_admin(user.id, chat.id):
        await callback_query.answer("Sizda bunday huquq yo'q!", show_alert=True)
        return
    
    num = int(callback_query.data.split('_')[2])
    
    try:
        cursor.execute(
            'UPDATE groups SET required_members = ? WHERE group_id = ?',
            (num, chat.id))
        conn.commit()
        
        if num > 0:
            await callback_query.message.edit_text(f"✅ Majburiy a'zolar soni {num} ga o'rnatildi")
        else:
            await callback_query.message.edit_text("✅ Majburiy a'zolik o'chirildi")
    except Exception as e:
        logger.error(f"Error in set_req callback: {e}")
        await callback_query.message.edit_text("⚠️ Sozlamalarni o'zgartirishda xatolik yuz berdi")
    
    await callback_query.answer()

@dp.message(Command("grant_privilege"))
async def grant_privilege_command(message: types.Message, state: FSMContext):
    user = message.from_user
    chat = message.chat
    
    if not await is_admin(user.id, chat.id):
        await message.reply("❌ Bu buyruq faqat adminlar uchun!")
        return
    
    args = message.text.split()
    
    if len(args) < 2:
        await state.set_state(AdminStates.waiting_for_user)
        await message.reply("🛂 Imtiyoz berish uchun foydalanuvchini reply qiling yoki ID sini yuboring:")
        return
    
    try:
        target_user_id = int(args[1])
        
        cursor.execute(
            'INSERT OR REPLACE INTO privileged_users (user_id, group_id, granted_by, granted_at) '
            'VALUES (?, ?, ?, ?)',
            (target_user_id, chat.id, user.id, datetime.now().isoformat()))
        conn.commit()
        
        try:
            await bot.send_message(
                target_user_id,
                f"🎉 Sizga {chat.title} guruhida imtiyoz berildi! Endi odam qo'shmasdan ham yozishingiz mumkin.")
        except Exception as e:
            logger.error(f"Error sending message to user: {e}")
        
        await message.reply(f"✅ {target_user_id} foydalanuvchiga imtiyoz berildi!")
    except ValueError:
        await message.reply("❌ Noto'g'ri ID formati!")
    except Exception as e:
        logger.error(f"Error in grant_privilege command: {e}")
        await message.reply("⚠️ Imtiyoz berishda xatolik yuz berdi")

@dp.message(AdminStates.waiting_for_user)
async def process_privilege_user(message: types.Message, state: FSMContext):
    user = message.from_user
    chat = message.chat
    
    target_user = None
    
    if message.reply_to_message:
        target_user = message.reply_to_message.from_user
    else:
        try:
            target_user_id = int(message.text)
            try:
                target_member = await bot.get_chat_member(chat.id, target_user_id)
                target_user = target_member.user
            except:
                await message.reply("❌ Bunday foydalanuvchi topilmadi!")
                await state.clear()
                return
        except ValueError:
            await message.reply("❌ Noto'g'ri ID formati!")
            await state.clear()
            return
    
    try:
        cursor.execute(
            'INSERT OR REPLACE INTO privileged_users (user_id, group_id, granted_by, granted_at) '
            'VALUES (?, ?, ?, ?)',
            (target_user.id, chat.id, user.id, datetime.now().isoformat()))
        conn.commit()
        
        try:
            await bot.send_message(
                target_user.id,
                f"🎉 Sizga {chat.title} guruhida imtiyoz berildi! Endi odam qo'shmasdan ham yozishingiz mumkin.")
        except Exception as e:
            logger.error(f"Error sending message to user: {e}")
        
        await message.reply(
            f"✅ {target_user.mention_html()} foydalanuvchiga imtiyoz berildi!")
    except Exception as e:
        logger.error(f"Error in process_privilege_user: {e}")
        await message.reply("⚠️ Imtiyoz berishda xatolik yuz berdi")
    
    await state.clear()

@dp.message(Command("revoke_privilege"))
async def revoke_privilege_command(message: types.Message):
    user = message.from_user
    chat = message.chat
    
    if not await is_admin(user.id, chat.id):
        await message.reply("❌ Bu buyruq faqat adminlar uchun!")
        return
    
    args = message.text.split()
    
    if len(args) < 2:
        await message.reply("🛂 Imtiyozni olib tashlash uchun foydalanuvchini reply qiling yoki ID sini yuboring:")
        return
    
    try:
        target_user_id = int(args[1])
        
        cursor.execute(
            'DELETE FROM privileged_users WHERE user_id = ? AND group_id = ?',
            (target_user_id, chat.id))
        conn.commit()
        
        try:
            await bot.send_message(
                target_user_id,
                f"⚠️ Sizdan {chat.title} guruhidagi imtiyoz olib tashlandi.")
        except Exception as e:
            logger.error(f"Error sending message to user: {e}")
        
        await message.reply(f"✅ {target_user_id} foydalanuvchidan imtiyoz olib tashlandi!")
    except ValueError:
        await message.reply("❌ Noto'g'ri ID formati!")
    except Exception as e:
        logger.error(f"Error in revoke_privilege command: {e}")
        await message.reply("⚠️ Imtiyozni olib tashlashda xatolik yuz berdi")

@dp.message(Command("mute"))
async def mute_command(message: types.Message):
    user = message.from_user
    chat = message.chat
    
    if not await is_admin(user.id, chat.id):
        await message.reply("❌ Bu buyruq faqat adminlar uchun!")
        return
    
    args = message.text.split()
    
    if len(args) < 2 or not message.reply_to_message:
        await message.reply("❌ Foydalanuvchini reply qiling va vaqtni kiriting!\nMisol: /mute 5 @foydalanuvchi")
        return
    
    try:
        minutes = int(args[1])
        if minutes <= 0:
            raise ValueError
        
        target_user = message.reply_to_message.from_user
        
        if target_user.id == (await bot.get_me()).id:
            await message.reply("❌ Men o'zimni mute qila olmayman!")
            return
        
        if await is_admin(target_user.id, chat.id):
            await message.reply("❌ Boshqa adminlarni mute qila olmaysiz!")
            return
        
        success = await mute_user(chat.id, target_user.id, minutes)
        if success:
            reply_msg = await message.reply(
                f"🔇 {target_user.mention_html()} {minutes} daqiqa mute qilindi.",
                reply_to_message_id=message.reply_to_message.message_id)
            asyncio.create_task(delete_message_with_delay(reply_msg))
        else:
            await message.reply("❌ Foydalanuvchini mute qilib bo'lmadi!")
    except ValueError:
        await message.reply("❌ Noto'g'ri vaqt formati! Butun son kiriting.")
    except Exception as e:
        logger.error(f"Error in mute command: {e}")
        await message.reply("⚠️ Mute qilishda xatolik yuz berdi")

@dp.message(Command("unmute"))
async def unmute_command(message: types.Message):
    user = message.from_user
    chat = message.chat
    
    if not await is_admin(user.id, chat.id):
        await message.reply("❌ Bu buyruq faqat adminlar uchun!")
        return
    
    if not message.reply_to_message:
        await message.reply("❌ Foydalanuvchini reply qiling!")
        return
    
    try:
        target_user = message.reply_to_message.from_user
        success = await unmute_user(chat.id, target_user.id)
        if success:
            reply_msg = await message.reply(
                f"🔊 {target_user.mention_html()} mutdan chiqarildi.",
                reply_to_message_id=message.reply_to_message.message_id)
            asyncio.create_task(delete_message_with_delay(reply_msg))
        else:
            await message.reply("❌ Foydalanuvchidan mutni olib bo'lmadi!")
    except Exception as e:
        logger.error(f"Error in unmute command: {e}")
        await message.reply("⚠️ Mutni olib tashlashda xatolik yuz berdi")

@dp.message(Command("set_welcome"))
async def set_welcome_command(message: types.Message, state: FSMContext):
    user = message.from_user
    chat = message.chat
    
    if not await is_admin(user.id, chat.id):
        await message.reply("❌ Bu buyruq faqat adminlar uchun!")
        return
    
    welcome_text = message.text.split(maxsplit=1)[1] if len(message.text.split()) > 1 else None
    
    if not welcome_text:
        await state.set_state(AdminStates.waiting_for_welcome_message)
        await message.reply("❌ Xush kelibsiz xabarini kiriting!\nMisol: /set_welcome Xush kelibsiz {user}!")
        return
    
    try:
        cursor.execute(
            'UPDATE groups SET welcome_message = ? WHERE group_id = ?',
            (welcome_text, chat.id))
        conn.commit()
        
        await message.reply(f"✅ Xush kelibsiz xabari yangilandi:\n\n{welcome_text}")
    except Exception as e:
        logger.error(f"Error in set_welcome command: {e}")
        await message.reply("⚠️ Xush kelibsiz xabarini o'zgartirishda xatolik yuz berdi")

@dp.message(AdminStates.waiting_for_welcome_message)
async def process_welcome_message(message: types.Message, state: FSMContext):
    user = message.from_user
    chat = message.chat
    
    welcome_text = message.text
    
    try:
        cursor.execute(
            'UPDATE groups SET welcome_message = ? WHERE group_id = ?',
            (welcome_text, chat.id))
        conn.commit()
        
        await message.reply(f"✅ Xush kelibsiz xabari yangilandi:\n\n{welcome_text}")
    except Exception as e:
        logger.error(f"Error in process_welcome_message: {e}")
        await message.reply("⚠️ Xush kelibsiz xabarini o'zgartirishda xatolik yuz berdi")
    
    await state.clear()

@dp.message()
async def message_handler(message: types.Message):
    user = message.from_user
    chat = message.chat
    
    if chat.type not in ['group', 'supergroup']:
        return
    
    # Skip processing for privileged users and admins
    if await is_privileged(user.id, chat.id) or await is_admin(user.id, chat.id):
        return
    
    # Check if user is muted
    try:
        cursor.execute(
            'SELECT muted_until FROM muted_users WHERE user_id = ? AND group_id = ?',
            (user.id, chat.id))
        muted = cursor.fetchone()
        
        if muted and datetime.fromisoformat(muted[0]) > datetime.now():
            try:
                await message.delete()
            except:
                pass
            return
    except Exception as e:
        logger.error(f"Error checking mute status: {e}")
    
    # Check required members
    try:
        cursor.execute(
            'SELECT required_members FROM groups WHERE group_id = ?',
            (chat.id,))
        group = cursor.fetchone()
        required_members = group[0] if group else 0
        
        if required_members > 0:
            count = await get_user_count(user.id, chat.id)
            
            if count < required_members:
                try:
                    await message.delete()
                except Exception as e:
                    logger.error(f"Error deleting message: {e}")
                
                # Create buttons
                buttons = [
                    [
                        InlineKeyboardButton(text="✅ Men qo'shdim", callback_data=f"check_members_{user.id}"),
                        InlineKeyboardButton(text="🎖 Imtiyoz", callback_data=f"request_privilege_{user.id}")
                    ]
                ]
                
                keyboard = InlineKeyboardMarkup(inline_keyboard=buttons)
                
                try:
                    warning_msg = await message.answer(
                        f"❌ {user.mention_html()}, guruhga yozish uchun {required_members} ta odam qo'shgan bo'lishingiz kerak. "
                        f"Siz hali {count} ta odam qo'shgansiz.",
                        reply_markup=keyboard)
                    
                    asyncio.create_task(delete_message_with_delay(warning_msg))
                    await mute_user(chat.id, user.id, 5)
                except Exception as e:
                    logger.error(f"Error sending warning message: {e}")
    except Exception as e:
        logger.error(f"Error in message handler: {e}")

@dp.callback_query(lambda c: c.data.startswith('check_members_'))
async def check_members_callback(callback_query: types.CallbackQuery):
    user_id = int(callback_query.data.split('_')[2])
    chat = callback_query.message.chat
    user = callback_query.from_user
    
    if user.id != user_id:
        await callback_query.answer("Bu siz uchun emas!", show_alert=True)
        return
    
    try:
        count = await get_user_count(user_id, chat.id)
        
        cursor.execute(
            'SELECT required_members FROM groups WHERE group_id = ?',
            (chat.id,))
        group = cursor.fetchone()
        required = group[0] if group else 0
        
        if count >= required:
            buttons = [
                [
                    InlineKeyboardButton(text="✅ Men qo'shdim", callback_data=f"check_members_{user.id}"),
                    InlineKeyboardButton(text="🎖 Imtiyoz", callback_data=f"request_privilege_{user.id}")
                ]
            ]
            
            keyboard = InlineKeyboardMarkup(inline_keyboard=buttons)
            
            try:
                await callback_query.message.edit_text(
                    f"✅ {user.mention_html()}, siz {count} ta odam qo'shgansiz. Endi yozishingiz mumkin!",
                    reply_markup=keyboard)
                
                await unmute_user(chat.id, user_id)
            except Exception as e:
                logger.error(f"Error editing message: {e}")
        else:
            await callback_query.answer(
                f"Siz hali {count} ta odam qo'shgansiz. {required - count} ta ko'proq odam qo'shishingiz kerak.",
                show_alert=True)
            await mute_user(chat.id, user_id, 5)
    except Exception as e:
        logger.error(f"Error in check_members callback: {e}")
        await callback_query.answer("⚠️ Xatolik yuz berdi", show_alert=True)
    
    await callback_query.answer()

@dp.callback_query(lambda c: c.data.startswith('request_privilege_'))
async def request_privilege_callback(callback_query: types.CallbackQuery):
    target_user_id = int(callback_query.data.split('_')[2])
    chat = callback_query.message.chat
    user = callback_query.from_user
    
    try:
        if await is_admin(user.id, chat.id):
            # Admin is granting privilege
            cursor.execute(
                'INSERT OR REPLACE INTO privileged_users (user_id, group_id, granted_by, granted_at) '
                'VALUES (?, ?, ?, ?)',
                (target_user_id, chat.id, user.id, datetime.now().isoformat()))
            conn.commit()
            
            try:
                target_user = await bot.get_chat_member(chat.id, target_user_id)
                await bot.send_message(
                    target_user.user.id,
                    f"🎉 Sizga {chat.title} guruhida imtiyoz berildi! Endi odam qo'shmasdan ham yozishingiz mumkin.")
            except Exception as e:
                logger.error(f"Error sending message to user: {e}")
            
            # Update the message
            buttons = [
                [
                    InlineKeyboardButton(text="✅ Men qo'shdim", callback_data=f"check_members_{target_user_id}"),
                    InlineKeyboardButton(text="🎖 Imtiyoz", callback_data=f"request_privilege_{target_user_id}")
                ]
            ]
            
            keyboard = InlineKeyboardMarkup(inline_keyboard=buttons)
            
            try:
                target_user = await bot.get_chat_member(chat.id, target_user_id)
                await callback_query.message.edit_text(
                    f"✅ {target_user.user.mention_html()} foydalanuvchiga imtiyoz berildi!\n"
                    f"📊 {target_user.user.full_name} {await get_user_count(target_user_id, chat.id)} ta odam qo'shgan.",
                    reply_markup=keyboard)
            except Exception as e:
                logger.error(f"Error editing message: {e}")
        else:
            # Regular user clicked - show error
            await callback_query.answer("❌ Faqat adminlar imtiyoz bera oladi!", show_alert=True)
    except Exception as e:
        logger.error(f"Error in request_privilege callback: {e}")
        await callback_query.answer("⚠️ Xatolik yuz berdi", show_alert=True)
    
    await callback_query.answer()

@dp.chat_member()
async def chat_member_handler(chat_member: types.ChatMemberUpdated):
    if chat_member.new_chat_member.status == 'member':
        # New member added
        inviter = chat_member.from_user
        new_member = chat_member.new_chat_member.user
        
        if inviter.id == new_member.id:
            # User joined by themselves
            return
        
        if new_member.id == (await bot.get_me()).id:
            # Bot added to group
            try:
                cursor.execute(
                    'INSERT OR IGNORE INTO groups (group_id, title, username, created_at) '
                    'VALUES (?, ?, ?, ?)',
                    (chat_member.chat.id, chat_member.chat.title, chat_member.chat.username, datetime.now().isoformat()))
                conn.commit()
                
                # Send welcome message to group
                await bot.send_message(
                    chat_member.chat.id,
                    "🤖 Bot guruhga qo'shildi! /help buyrug'i orqali buyruqlar ro'yxatini ko'rishingiz mumkin.")
            except Exception as e:
                logger.error(f"Error adding bot to group: {e}")
            return
        
        # Update inviter's count
        try:
            cursor.execute(
                'INSERT INTO members_count (user_id, group_id, count) '
                'VALUES (?, ?, 1) '
                'ON CONFLICT(user_id, group_id) DO UPDATE SET count = count + 1',
                (inviter.id, chat_member.chat.id))
            conn.commit()
            
            # Get welcome message
            cursor.execute(
                'SELECT welcome_message FROM groups WHERE group_id = ?',
                (chat_member.chat.id,))
            welcome_message = cursor.fetchone()
            welcome_text = welcome_message[0] if welcome_message else "Xush kelibsiz {user}!"
            
            # Send welcome message
            welcome_text = welcome_text.replace("{user}", new_member.mention_html())
            await bot.send_message(
                chat_member.chat.id,
                welcome_text)
        except Exception as e:
            logger.error(f"Error in chat_member handler: {e}")

async def on_startup():
    logger.info("Bot ishga tushdi!")
    try:
        await bot.send_message(ADMIN_ID, "🤖 Bot ishga tushdi!")
    except Exception as e:
        logger.error(f"Adminga xabar yuborishda xato: {e}")

async def on_shutdown():
    logger.info("Bot to'xtatilmoqda...")
    try:
        await bot.send_message(ADMIN_ID, "⚠️ Bot to'xtatilmoqda...")
    except:
        pass
    conn.close()

async def main():
    await dp.start_polling(bot)

if __name__ == '__main__':
    dp.startup.register(on_startup)
    dp.shutdown.register(on_shutdown)
    asyncio.run(main())