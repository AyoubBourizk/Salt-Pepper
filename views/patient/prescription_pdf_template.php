<div id="pdf-template" style="display: none;">
    <div style="font-family: 'Helvetica', sans-serif; padding: 40px; color: #000; background: #fff; width: 210mm; min-height: 297mm; margin: 0 auto;">
        <!-- Header -->
        <div style="border-bottom: 2px solid #2563eb; padding-bottom: 20px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h1 style="color: #2563eb; margin: 0; font-size: 24px;">Portail Médical</h1>
                <p style="margin: 5px 0 0; font-size: 14px; color: #666;">Gestion des soins de santé</p>
            </div>
            <div style="text-align: right;">
                <h2 style="margin: 0; font-size: 18px;">ORDONNANCE</h2>
                <p style="margin: 5px 0 0; font-size: 14px;">N° <span id="pdf-id"></span></p>
                <p style="margin: 5px 0 0; font-size: 14px;">Date: <span id="pdf-date"></span></p>
            </div>
        </div>

        <!-- Doctor Info -->
        <div style="margin-bottom: 30px;">
            <h3 style="font-size: 16px; margin-bottom: 10px; color: #333;">Médecin Prescripteur</h3>
            <div style="background: #f8fafc; padding: 15px; border-radius: 4px;">
                <strong id="pdf-doctor-name" style="display: block; font-size: 16px; margin-bottom: 5px;"></strong>
                <span id="pdf-doctor-specialty" style="display: block; color: #666; font-size: 14px;"></span>
                <span id="pdf-doctor-address" style="display: block; color: #666; font-size: 14px; margin-top: 5px;"></span>
            </div>
        </div>

        <!-- Patient Info -->
        <div style="margin-bottom: 40px;">
            <h3 style="font-size: 16px; margin-bottom: 10px; color: #333;">Patient</h3>
            <div style="border: 1px solid #e2e8f0; padding: 15px; border-radius: 4px;">
                <strong id="pdf-patient-name" style="display: block; font-size: 16px;"></strong>
            </div>
        </div>

        <!-- Prescription Content -->
        <div style="margin-bottom: 50px;">
            <h3 style="font-size: 16px; margin-bottom: 15px; color: #333;">Prescription</h3>
            <div id="pdf-content" style="font-size: 15px; line-height: 1.6; white-space: pre-wrap;"></div>
        </div>

        <!-- Footer -->
        <div style="margin-top: auto; padding-top: 30px; border-top: 1px solid #e2e8f0; text-align: center; font-size: 12px; color: #999;">
            <p>Ce document est une ordonnance électronique générée via le Portail Médical.</p>
            <p>Signature électronique valide.</p>
        </div>
    </div>
</div>
