<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🐾 Pet Care Hub Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Welcome Banner --}}
            <div style="background: linear-gradient(135deg, #d97706, #92400e); border-radius: 16px; padding: 32px; color: white;">
                <h1 style="font-size: 1.8rem; font-weight: 800; margin-bottom: 8px;">
                    Welcome back, {{ Auth::user()->name }}! 🐾
                </h1>
                <p style="opacity: 0.85;">Your Pet Care Hub is up to date. Keep your pets healthy and happy!</p>
            </div>

            {{-- Stats Cards --}}
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
                <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <p style="color: #6b7280; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">Total Pets</p>
                    <p style="font-size: 2rem; font-weight: 800; color: #d97706;">12</p>
                    <p style="color: #10b981; font-size: 0.85rem;">↑ 2 new this month</p>
                </div>
                <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <p style="color: #6b7280; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">Appointments</p>
                    <p style="font-size: 2rem; font-weight: 800; color: #d97706;">5</p>
                    <p style="color: #6b7280; font-size: 0.85rem;">Scheduled this week</p>
                </div>
                <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <p style="color: #6b7280; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">Vaccinations</p>
                    <p style="font-size: 2rem; font-weight: 800; color: #d97706;">3</p>
                    <p style="color: #ef4444; font-size: 0.85rem;">⚠ Due this month</p>
                </div>
                <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <p style="color: #6b7280; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">Next Checkup</p>
                    <p style="font-size: 2rem; font-weight: 800; color: #d97706;">3 Days</p>
                    <p style="color: #6b7280; font-size: 0.85rem;">Scheduled: Apr 29, 2026</p>
                </div>
            </div>

            {{-- Recent Activity Table --}}
            <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h3 style="font-size: 1.1rem; font-weight: 700; color: #374151;">Recent Pet Activity</h3>
                    <a href="#" style="color: #d97706; font-size: 0.9rem; font-weight: 600;">View All</a>
                </div>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid #f3f4f6;">
                            <th style="text-align:left; padding: 8px; color: #d97706; font-size: 0.8rem; text-transform: uppercase;">Pet</th>
                            <th style="text-align:left; padding: 8px; color: #d97706; font-size: 0.8rem; text-transform: uppercase;">Activity</th>
                            <th style="text-align:left; padding: 8px; color: #d97706; font-size: 0.8rem; text-transform: uppercase;">Status</th>
                            <th style="text-align:left; padding: 8px; color: #d97706; font-size: 0.8rem; text-transform: uppercase;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 12px 8px;">🐶 Jerick</td>
                            <td style="padding: 12px 8px;">Vaccination</td>
                            <td style="padding: 12px 8px;"><span style="background:#d1fae5; color:#065f46; padding: 2px 10px; border-radius: 20px; font-size: 0.8rem;">Completed</span></td>
                            <td style="padding: 12px 8px; color: #6b7280;">2 hours ago</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 12px 8px;">🐱 Luna</td>
                            <td style="padding: 12px 8px;">Grooming</td>
                            <td style="padding: 12px 8px;"><span style="background:#fef3c7; color:#92400e; padding: 2px 10px; border-radius: 20px; font-size: 0.8rem;">Pending</span></td>
                            <td style="padding: 12px 8px; color: #6b7280;">Yesterday</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 12px 8px;">🐰 Sofhia</td>
                            <td style="padding: 12px 8px;">Checkup</td>
                            <td style="padding: 12px 8px;"><span style="background:#d1fae5; color:#065f46; padding: 2px 10px; border-radius: 20px; font-size: 0.8rem;">Completed</span></td>
                            <td style="padding: 12px 8px; color: #6b7280;">3 days ago</td>
                        </tr>
                        <tr>
                            <td style="padding: 12px 8px;">🐶 Meghan</td>
                            <td style="padding: 12px 8px;">Deworming</td>
                            <td style="padding: 12px 8px;"><span style="background:#fee2e2; color:#991b1b; padding: 2px 10px; border-radius: 20px; font-size: 0.8rem;">Overdue</span></td>
                            <td style="padding: 12px 8px; color: #6b7280;">1 week ago</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>